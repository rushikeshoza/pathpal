<?php declare(strict_types=1);

// app/Contracts/StripeSubscriptionPlanPricingClientInterface.php

namespace App\Contracts;

/**
 * Stripe API operations for subscription plan recurring prices and coupons (immutable prices).
 */
interface StripeSubscriptionPlanPricingClientInterface
{
    /**
     * Create a new recurring Price on the product; returns the new Stripe price id.
     *
     * @param string $stripeProductId Stripe product id.
     * @param int    $unitAmountCents Base amount in minor units (e.g. cents).
     * @param string $currency        Lowercase ISO currency.
     * @param string $stripeInterval  Stripe recurring interval: month|year.
     * @param string $nickname        Human-readable label in Stripe dashboard.
     * @return string New price id (e.g. price_...).
     */
    public function createRecurringPrice(
        string $stripeProductId,
        int $unitAmountCents,
        string $currency,
        string $stripeInterval,
        string $nickname
    ): string;

    /**
     * Create a percent-off coupon (applies each cycle when duration is forever).
     *
     * @param int    $percentOff Whole percent 1–100.
     * @param string $name       Stripe coupon name (short).
     * @param string $duration   Stripe duration: forever, once, repeating.
     * @return string New coupon id.
     */
    public function createPercentCoupon(int $percentOff, string $name, string $duration): string;

    /**
     * Create a fixed-amount coupon in minor units (e.g. cents off per invoice).
     *
     * @param int    $amountOffCents Amount off in minor units.
     * @param string $currency       Lowercase ISO currency.
     * @param string $name           Stripe coupon name (short).
     * @param string $duration       Stripe duration: forever, once, repeating.
     * @return string New coupon id.
     */
    public function createFixedAmountCoupon(
        int $amountOffCents,
        string $currency,
        string $name,
        string $duration
    ): string;
}

