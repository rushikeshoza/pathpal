<?php declare(strict_types=1);

// app/Contracts/AdminSubscriptionPlanPricingServiceInterface.php

namespace App\Contracts;

use App\DTO\Subscription\SubscriptionPlanAdminEditDTO;

interface AdminSubscriptionPlanPricingServiceInterface
{
    /**
     * Plan snapshot for the pricing edit form, or null if not found / not allowed.
     */
    public function getEditablePlan(string $planUuid): ?SubscriptionPlanAdminEditDTO;

    /**
     * Update base price + discount, create new Stripe Price (and optional Coupon), persist mapping.
     *
     * @param array<string, mixed> $validated From FormRequest (price, discount_type, …).
     * @return bool True if Stripe/DB were updated; false when submitted values match existing data.
     */
    public function updatePricing(string $planUuid, array $validated): bool;
}
