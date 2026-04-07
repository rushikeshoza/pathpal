<?php declare(strict_types=1);

// app/DTO/Subscription/SubscriptionPlanAdminEditDTO.php

namespace App\DTO\Subscription;

/**
 * Admin edit form payload for subscription plan pricing (benefits read-only).
 */
final class SubscriptionPlanAdminEditDTO
{
    /**
     * @param array<int, string> $benefits
     */
    public function __construct(
        public readonly string $uuid,
        public readonly string $slug,
        public readonly string $name,
        public readonly float $originalPrice,
        public readonly float $finalPrice,
        public readonly string $discountType,
        public readonly ?float $discountValue,
        public readonly ?string $billingInterval,
        public readonly array $benefits,
    ) {
    }
}
