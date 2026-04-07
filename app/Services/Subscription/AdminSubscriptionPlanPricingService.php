<?php declare(strict_types=1);

// app/Services/Subscription/AdminSubscriptionPlanPricingService.php

namespace App\Services\Subscription;

use App\Contracts\AdminSubscriptionPlanPricingServiceInterface;
use App\Contracts\StripeSubscriptionPlanPricingClientInterface;
use App\Contracts\SubscriptionPlanAdminRepositoryInterface;
use App\DTO\Subscription\SubscriptionPlanAdminEditDTO;
use App\Enums\SubscriptionPlanDiscountTypeEnum;
use App\Exceptions\SubscriptionPlanPricingUpdateException;
use App\Support\Subscription\SubscriptionPlanPricingMath;
use Illuminate\Support\Facades\DB;

/**
 * Admin pricing updates: new Stripe Price (+ optional Coupon) then DB mapping (existing subs unchanged).
 */
final class AdminSubscriptionPlanPricingService implements AdminSubscriptionPlanPricingServiceInterface
{
    private const BILLING_MONTH = 'MONTH';

    private const BILLING_YEAR = 'YEAR';

    /**
     * @param SubscriptionPlanAdminRepositoryInterface $repository
     * @param StripeSubscriptionPlanPricingClientInterface $stripePricing
     */
    public function __construct(
        private readonly SubscriptionPlanAdminRepositoryInterface $repository,
        private readonly StripeSubscriptionPlanPricingClientInterface $stripePricing,
    ) {
    }

    /**
     * @inheritdoc
     */
    public function getEditablePlan(string $planUuid): ?SubscriptionPlanAdminEditDTO
    {
        $row = $this->repository->findPricingEditRowByUuid($planUuid, $this->allowedSlugs());

        return $row === null ? null : $this->mapRowToEditDto($row);
    }

    /**
     * @inheritdoc
     */
    public function updatePricing(string $planUuid, array $validated): bool
    {
        $row = $this->assertEditablePlanRow(
            $this->repository->findPricingEditRowByUuid($planUuid, $this->allowedSlugs()),
        );
        $stripeProductId = trim((string) ($row['stripe_product_id'] ?? ''));
        $parsed = $this->parsePricingUpdate($validated, $row);
        if ($this->isPricingUnchanged($row, $parsed)) {
            return false;
        }

        $nickname = $this->truncateStripeLabel(
            $parsed['slug'] . ' ' . (string) $parsed['original'],
            (int) config('subscription_plans.stripe_price_nickname_max_length'),
        );
        $newPriceId = $this->createStripePriceOrFail(
            $stripeProductId,
            $parsed['unit_cents'],
            $parsed['currency'],
            $parsed['interval'],
            $nickname,
        );
        $couponId = $this->createStripeCouponOrNull(
            $parsed['type'],
            $parsed['discount_val'],
            $parsed['currency'],
            $parsed['slug'],
        );
        $payload = $this->composeDbPayload($parsed, $newPriceId, $couponId);

        DB::transaction(function () use ($row, $payload): void {
            $this->repository->updatePricingById((int) $row['id'], $payload);
        });

        return true;
    }

    /**
     * @param array<string, mixed>|null $row
     * @return array<string, mixed>
     */
    private function assertEditablePlanRow(?array $row): array
    {
        if ($row === null) {
            throw new SubscriptionPlanPricingUpdateException(trans('subscription_plans.errors.plan_not_found'));
        }

        if (trim((string) ($row['stripe_product_id'] ?? '')) === '') {
            throw new SubscriptionPlanPricingUpdateException(trans('subscription_plans.errors.missing_stripe_product'));
        }

        return $row;
    }

    /**
     * @param array<string, mixed> $validated
     * @param array<string, mixed> $row
     * @return array{
     *     type: SubscriptionPlanDiscountTypeEnum,
     *     original: float,
     *     discount_val: float|null,
     *     final: float,
     *     currency: string,
     *     unit_cents: int,
     *     interval: string,
     *     slug: string
     * }
     */
    private function parsePricingUpdate(array $validated, array $row): array
    {
        $original = (float) $validated['price'];
        $type = SubscriptionPlanDiscountTypeEnum::from((string) $validated['discount_type']);
        $discountVal = null;
        if ($type !== SubscriptionPlanDiscountTypeEnum::NONE) {
            $raw = $validated['discount_value'] ?? null;
            $discountVal = ($raw !== null && $raw !== '') ? (float) $raw : null;
        }

        $minor = (int) config('subscription_plans.minor_unit_multiplier');

        return [
            'type' => $type,
            'original' => $original,
            'discount_val' => $discountVal,
            'final' => SubscriptionPlanPricingMath::finalPriceUsd($original, $type, $discountVal),
            'currency' => (string) config('subscription_plans.stripe_currency'),
            'unit_cents' => $this->dollarsToMinorUnits($original, $minor),
            'interval' => $this->mapBillingToStripeInterval((string) ($row['billing_interval'] ?? self::BILLING_MONTH)),
            'slug' => (string) ($row['slug'] ?? ''),
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @param array{
     *     type: SubscriptionPlanDiscountTypeEnum,
     *     original: float,
     *     discount_val: float|null,
     *     final: float,
     *     currency: string,
     *     unit_cents: int,
     *     interval: string,
     *     slug: string
     * } $parsed
     */
    private function isPricingUnchanged(array $row, array $parsed): bool
    {
        $existingPrice = round((float) ($row['price'] ?? 0.0), 2);
        $newPrice = round($parsed['original'], 2);
        if (abs($existingPrice - $newPrice) > 0.000_01) {
            return false;
        }

        $existingType = SubscriptionPlanDiscountTypeEnum::tryFrom((string) ($row['discount_type'] ?? ''))
            ?? SubscriptionPlanDiscountTypeEnum::NONE;
        if ($existingType !== $parsed['type']) {
            return false;
        }

        return $this->discountValuesEquivalent(
            $this->normalizedStoredDiscountValue($existingType, $row['discount_value'] ?? null),
            $parsed['type'] === SubscriptionPlanDiscountTypeEnum::NONE
                ? null
                : $parsed['discount_val'],
        );
    }

    /**
     * @param mixed $storedDiscount Raw DB value.
     */
    private function normalizedStoredDiscountValue(
        SubscriptionPlanDiscountTypeEnum $type,
        mixed $storedDiscount,
    ): ?float {
        if ($type === SubscriptionPlanDiscountTypeEnum::NONE) {
            return null;
        }

        if ($storedDiscount === null || $storedDiscount === '') {
            return null;
        }

        return (float) $storedDiscount;
    }

    /**
     * @param float|null $a Stored or submitted discount (USD or percent value).
     * @param float|null $b Other side for comparison.
     */
    private function discountValuesEquivalent(?float $a, ?float $b): bool
    {
        if ($a === null && $b === null) {
            return true;
        }

        if ($a === null || $b === null) {
            return false;
        }

        return abs(round($a, 2) - round($b, 2)) < 0.000_01;
    }

    /**
     * @param array{
     *     type: SubscriptionPlanDiscountTypeEnum,
     *     original: float,
     *     discount_val: float|null,
     *     final: float,
     *     currency: string,
     *     unit_cents: int,
     *     interval: string,
     *     slug: string
     * } $parsed
     * @return array<string, mixed>
     */
    private function composeDbPayload(array $parsed, string $newPriceId, ?string $couponId): array
    {
        $type = $parsed['type'];

        return [
            'stripe_price_id' => $newPriceId,
            'stripe_coupon_id' => $couponId,
            'final_price' => $parsed['final'],
            'price' => $parsed['original'],
            'discount_type' => $type->value,
            'discount_value' => $type === SubscriptionPlanDiscountTypeEnum::NONE ? null : $parsed['discount_val'],
        ];
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapRowToEditDto(array $row): SubscriptionPlanAdminEditDTO
    {
        $free = isset($row['free_workshops']) ? (int) $row['free_workshops'] : 0;
        $slug = (string) ($row['slug'] ?? '');
        $original = isset($row['price']) ? (float) $row['price'] : 0.0;
        $final = isset($row['final_price']) ? (float) $row['final_price'] : $original;
        $discountRaw = $row['discount_value'] ?? null;
        $discountValue = ($discountRaw === null || $discountRaw === '') ? null : (float) $discountRaw;

        return new SubscriptionPlanAdminEditDTO(
            uuid: (string) ($row['uuid'] ?? ''),
            slug: $slug,
            name: (string) ($row['name'] ?? ''),
            originalPrice: $original,
            finalPrice: $final,
            discountType: (string) ($row['discount_type'] ?? SubscriptionPlanDiscountTypeEnum::NONE->value),
            discountValue: $discountValue,
            billingInterval: isset($row['billing_interval']) ? (string) $row['billing_interval'] : null,
            benefits: SubscriptionPlanPricingMath::benefitLines($free),
        );
    }

    /**
     * @return array<int, string>
     */
    private function allowedSlugs(): array
    {
        /** @var array<int, string> */
        return config('subscription_plans.admin_allowed_slugs', []);
    }

    private function createStripePriceOrFail(
        string $stripeProductId,
        int $unitAmountCents,
        string $currency,
        string $stripeInterval,
        string $nickname
    ): string {
        try {
            return $this->stripePricing->createRecurringPrice(
                $stripeProductId,
                $unitAmountCents,
                $currency,
                $stripeInterval,
                $nickname,
            );
        } catch (\Throwable $e) {
            throw new SubscriptionPlanPricingUpdateException($e->getMessage(), 0, $e);
        }
    }

    private function createStripeCouponOrNull(
        SubscriptionPlanDiscountTypeEnum $type,
        ?float $discountValue,
        string $currency,
        string $slug
    ): ?string {
        if ($type === SubscriptionPlanDiscountTypeEnum::NONE) {
            return null;
        }

        $duration = (string) config('subscription_plans.stripe_coupon_duration');
        $maxLen = (int) config('subscription_plans.stripe_coupon_name_max_length');
        $minor = (int) config('subscription_plans.minor_unit_multiplier');

        try {
            return $this->createCouponByType($type, $discountValue, $currency, $slug, $duration, $maxLen, $minor);
        } catch (\Throwable $e) {
            throw new SubscriptionPlanPricingUpdateException($e->getMessage(), 0, $e);
        }
    }

    private function createCouponByType(
        SubscriptionPlanDiscountTypeEnum $type,
        ?float $discountValue,
        string $currency,
        string $slug,
        string $duration,
        int $nameMaxLen,
        int $minorMultiplier
    ): string {
        $baseName = $slug . '-' . $type->value;
        $name = $this->truncateStripeLabel($baseName, $nameMaxLen);

        if ($type === SubscriptionPlanDiscountTypeEnum::PERCENT) {
            $pct = (int) round(min(
                (float) config('subscription_plans.percent_discount_max'),
                max(0.0, $discountValue ?? 0.0),
            ));

            return $this->stripePricing->createPercentCoupon($pct, $name, $duration);
        }

        $cents = $this->dollarsToMinorUnits((float) ($discountValue ?? 0.0), $minorMultiplier);

        return $this->stripePricing->createFixedAmountCoupon(max(1, $cents), $currency, $name, $duration);
    }

    private function dollarsToMinorUnits(float $dollars, int $multiplier): int
    {
        return (int) round($dollars * $multiplier);
    }

    private function mapBillingToStripeInterval(string $billing): string
    {
        $u = strtoupper(trim($billing));

        return match ($u) {
            self::BILLING_YEAR => 'year',
            default => 'month',
        };
    }

    private function truncateStripeLabel(string $value, int $maxLength): string
    {
        if (strlen($value) <= $maxLength) {
            return $value;
        }

        return substr($value, 0, $maxLength);
    }
}
