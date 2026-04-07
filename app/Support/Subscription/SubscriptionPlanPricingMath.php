<?php declare(strict_types=1);

// app/Support/Subscription/SubscriptionPlanPricingMath.php

namespace App\Support\Subscription;

use App\Enums\SubscriptionPlanDiscountTypeEnum;

/**
 * Pure helpers for admin subscription plan pricing math and read-only benefit copy.
 */
final class SubscriptionPlanPricingMath
{
    /**
     * Read-only benefit lines for admin list/edit (not editable in admin).
     *
     * @return array<int, string>
     */
    public static function benefitLines(int $freeWorkshops): array
    {
        if ($freeWorkshops <= 0) {
            return [];
        }

        return ['Includes ' . $freeWorkshops . ' free workshops'];
    }

    /**
     * Effective monthly USD after applying configured discount.
     */
    public static function finalPriceUsd(
        float $original,
        SubscriptionPlanDiscountTypeEnum $type,
        ?float $discountValue
    ): float {
        $percentCap = (float) config('subscription_plans.percent_discount_max');

        return match ($type) {
            SubscriptionPlanDiscountTypeEnum::NONE => round($original, 2),
            SubscriptionPlanDiscountTypeEnum::PERCENT => self::applyPercentOffUsd(
                $original,
                $discountValue ?? 0.0,
                $percentCap,
            ),
            SubscriptionPlanDiscountTypeEnum::FIXED => round(max(0.0, $original - ($discountValue ?? 0.0)), 2),
        };
    }

    private static function applyPercentOffUsd(float $original, float $percentOff, float $percentCap): float
    {
        $p = min($percentCap, max(0.0, $percentOff));

        return round($original * (1 - $p / 100.0), 2);
    }
}
