<?php declare(strict_types=1);
// app/Repositories/Frontend/UserSubscriptionRepository.php

namespace App\Repositories\Frontend;

use App\Models\UserSubscription;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class UserSubscriptionRepository
 *
 * Repository for user subscription operations.
 *
 * @package App\Repositories\Frontend
 */
class UserSubscriptionRepository extends BaseRepository
{
    /**
     * UserSubscriptionRepository constructor.
     *
     * @param UserSubscription $model
     */
    public function __construct(UserSubscription $model)
    {
        parent::__construct($model);
    }

    /**
     * Get the query for active user subscriptions with their plans.
     *
     * @param  int  $userId
     * @return Builder
     */
    public function getActiveSubscriptionQuery(int $userId): Builder
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('status', 'ACTIVE')
            ->with(['subscriptionPlan']);
    }

    /**
     * Get the active subscription ID for a user.
     *
     * @param  int  $userId
     * @return int|null
     */
    public function getActiveSubscriptionId(int $userId): ?int
    {
        $id = $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('status', 'ACTIVE')
            ->value('id');

        return $id ? (int)$id : null;
    }

    /**
     * Update or create a user's subscription record.
     *
     * @param  array  $identifier
     * @param  array  $data
     * @return UserSubscription
     */
    public function updateOrCreate(array $identifier, array $data): UserSubscription
    {
        $model = $this->model->newQuery()->updateOrCreate($identifier, $data);

        if (!($model instanceof UserSubscription)) {
            throw new \RuntimeException('Failed to create or update UserSubscription');
        }

        return $model;
    }

    /**
     * Check if the user has available workshop credits.
     *
     * @param  int   $userId
     * @param  bool  $lock
     * @return bool
     */
    public function hasAvailableCredits(int $userId, bool $lock = false): bool
    {
        $query = $this->getActiveSubscriptionQuery($userId);

        if ($lock) {
            $query->lockForUpdate();
        }

        /** @var UserSubscription|null $subscription */
        $subscription = $query->first();

        if ($subscription === null || $subscription->subscriptionPlan === null) {
            return false;
        }

        return $subscription->subscriptionPlan->free_workshops > $subscription->free_workshops_used;
    }

    /**
     * Increment the used free workshops count for the active subscription.
     *
     * @param  int  $userId
     * @return void
     */
    public function incrementFreeWorkshopsUsed(int $userId): void
    {
        $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('status', 'ACTIVE')
            ->increment('free_workshops_used');
    }

    /**
     * Fulfill a subscription for a user.
     *
     * @param  int    $userId
     * @param  int    $planId
     * @param  array  $sessionData
     * @return UserSubscription
     */
    public function fulfillSubscription(int $userId, int $planId, array $sessionData): UserSubscription
    {
        return $this->updateOrCreate(
            ['user_id' => $userId],
            [
                'subscription_plan_id' => $planId,
                'stripe_customer_id' => $sessionData['customer'] ?? null,
                'stripe_subscription_id' => $sessionData['subscription'] ?? null,
                'status' => 'ACTIVE',
                'current_period_start' => now(),
                'current_period_end' => now()->addMonth(),
                'free_workshops_used' => 0,
            ]
        );
    }
}
