<?php declare(strict_types=1);

// app/Services/Stripe/StripeSubscriptionPlanPricingClient.php

namespace App\Services\Stripe;

use App\Contracts\StripeSubscriptionPlanPricingClientInterface;

/**
 * Thin Stripe SDK wrapper for subscription plan Price/Coupon creation (never mutates existing prices).
 */
final class StripeSubscriptionPlanPricingClient implements StripeSubscriptionPlanPricingClientInterface
{
    private const STRIPE_CLASS = '\Stripe\Stripe';

    private const PRICE_CLASS = '\Stripe\Price';

    private const COUPON_CLASS = '\Stripe\Coupon';

    /**
     * @param string $secret Stripe secret key from config.
     */
    public function __construct(private readonly string $secret)
    {
        if (class_exists(self::STRIPE_CLASS)) {
            call_user_func([self::STRIPE_CLASS, 'setApiKey'], $this->secret);
        }
    }

    /**
     * @inheritdoc
     */
    public function createRecurringPrice(
        string $stripeProductId,
        int $unitAmountCents,
        string $currency,
        string $stripeInterval,
        string $nickname
    ): string {
        $price = call_user_func([self::PRICE_CLASS, 'create'], [
            'product' => $stripeProductId,
            'currency' => $currency,
            'unit_amount' => $unitAmountCents,
            'recurring' => ['interval' => $stripeInterval],
            'nickname' => $nickname,
        ]);

        return (string) $price->id;
    }

    /**
     * @inheritdoc
     */
    public function createPercentCoupon(int $percentOff, string $name, string $duration): string
    {
        $coupon = call_user_func([self::COUPON_CLASS, 'create'], [
            'percent_off' => $percentOff,
            'duration' => $duration,
            'name' => $name,
        ]);

        return (string) $coupon->id;
    }

    /**
     * @inheritdoc
     */
    public function createFixedAmountCoupon(
        int $amountOffCents,
        string $currency,
        string $name,
        string $duration
    ): string {
        $coupon = call_user_func([self::COUPON_CLASS, 'create'], [
            'amount_off' => $amountOffCents,
            'currency' => $currency,
            'duration' => $duration,
            'name' => $name,
        ]);

        return (string) $coupon->id;
    }
}
