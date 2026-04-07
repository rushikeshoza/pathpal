<?php declare(strict_types=1);

// app/Contracts/SubscriptionPlanAdminRepositoryInterface.php

namespace App\Contracts;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface SubscriptionPlanAdminRepositoryInterface
{
    /**
     * Active plans whose slug is in the allow-list (backend-enforced; ignores other DB rows).
     *
     * @param array<int, string> $allowedSlugs
     * @return Collection<int, SubscriptionPlan>
     */
    public function getActiveBySlugs(array $allowedSlugs): Collection;

    /**
     * Eloquent query for admin plan listing (DataTables): allow-listed slugs, active only.
     *
     * @return Builder<SubscriptionPlan>
     */
    public function adminListDataTableQuery(): Builder;

    /**
     * Single active plan row for admin pricing edit, restricted by slug allow-list.
     *
     * @param array<int, string> $allowedSlugs
     * @return array<string, mixed>|null
     */
    public function findPricingEditRowByUuid(string $uuid, array $allowedSlugs): ?array;

    /**
     * Persist pricing/discount fields after Stripe objects are created.
     *
     * @param array<string, mixed> $attributes
     */
    public function updatePricingById(int $planId, array $attributes): bool;
}
