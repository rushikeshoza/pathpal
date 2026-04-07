<?php declare(strict_types=1);

// app/Repositories/Admin/SubscriptionPlanAdminRepository.php

namespace App\Repositories\Admin;

use App\Contracts\SubscriptionPlanAdminRepositoryInterface;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Admin subscription plan repository (queries only; no Stripe).
 */
final class SubscriptionPlanAdminRepository implements SubscriptionPlanAdminRepositoryInterface
{
    /**
     * @param SubscriptionPlan $model
     */
    public function __construct(private readonly SubscriptionPlan $model)
    {
    }

    /**
     * @inheritdoc
     */
    public function getActiveBySlugs(array $allowedSlugs): Collection
    {
        return $this->model->newQuery()
            ->select([
                'uuid',
                'slug',
                'name',
                'price',
                'final_price',
                'discount_type',
                'discount_value',
                'billing_interval',
                'free_workshops',
                'is_active',
            ])
            ->whereIn('slug', $allowedSlugs)
            ->where('is_active', true)
            ->whereNotNull('slug')
            ->orderBy('slug')
            ->get();
    }

    /**
     * @inheritdoc
     */
    public function adminListDataTableQuery(): Builder
    {
        $slugs = config('subscription_plans.admin_allowed_slugs', []);

        return $this->model->newQuery()
            ->select([
                'id',
                'uuid',
                'name',
                'slug',
                'price',
                'final_price',
                'discount_type',
                'discount_value',
                'billing_interval',
                'free_workshops',
            ])
            ->whereIn('slug', $slugs)
            ->where('is_active', true)
            ->whereNotNull('slug');
    }

    /**
     * @inheritdoc
     */
    public function findPricingEditRowByUuid(string $uuid, array $allowedSlugs): ?array
    {
        $row = $this->model->newQuery()
            ->select([
                'id',
                'uuid',
                'slug',
                'name',
                'price',
                'stripe_product_id',
                'stripe_price_id',
                'billing_interval',
                'free_workshops',
                'final_price',
                'discount_type',
                'discount_value',
            ])
            ->where('uuid', $uuid)
            ->whereIn('slug', $allowedSlugs)
            ->where('is_active', true)
            ->whereNotNull('slug')
            ->first();

        return $row === null ? null : $row->toArray();
    }

    /**
     * @inheritdoc
     */
    public function updatePricingById(int $planId, array $attributes): bool
    {
        return (bool) $this->model->newQuery()->whereKey($planId)->update($attributes);
    }
}
