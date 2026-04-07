<?php

namespace App\Services;

use App\Repositories\SubscriptionRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SubscriptionService
 *
 * Service class for managing Subscription, including retrieval, creation, updating, and deletion.
 *
 * @package App\Services
 */
class SubscriptionService
{
    /**
     * @var SubscriptionRepository The repository for interacting with Subscription data.
     */
    protected $subscriptionRepository;

    /**
     * SubscriptionRepository constructor.
     *
     * @param SubscriptionRepository $subscriptionRepository
     * The repository for interacting with Subscription data.
     */
    public function __construct(SubscriptionRepository $subscriptionRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
    }

    /**
     * Get the query builder for Subscription.
     *
     * @return Builder
     */
    public function getSubscriptionsQuery(): Builder
    {
        return $this->subscriptionRepository->query();
    }

    /**
     * Find an Subscription by their UUID.
     *
     * @param string $subscriptionUuid The UUID of the Subscription.
     *
     * @return Model|null The Subscription model or null if not found.
     */
    public function findBySubscriptionUuid(string $subscriptionUuid): ?Model
    {
        return $this->subscriptionRepository->findByUuid($subscriptionUuid);
    }

    /**
     * Create a new Subscription.
     *
     * @param array $subscriptionData The data for creating the Subscription.
     *
     * @return Model The created Subscription model.
     */
    public function createSubscription(array $subscriptionData): Model
    {
        return $this->subscriptionRepository->create($subscriptionData);
    }

    /**
     * Update an existing Subscription.
     *
     * @param string $subscriptionUuid The UUID of the Subscription to be updated.
     * @param array  $subscriptionData The data for updating the Subscription.
     *
     * @return bool True on successful update, false otherwise.
     */
    public function updateSubscription(string $subscriptionUuid, array $subscriptionData): bool
    {
        if ($subscriptionData['trial_plan']) {
            $subscriptionData['price'] = 0;
            $subscriptionData['discount'] = 0;
        }
        return $this->subscriptionRepository->updateByUuid($subscriptionUuid, $subscriptionData);
    }

    /**
     * Delete an Subscription by UUID.
     *
     * @param string $subscriptionUuid The UUID of the Subscription to be deleted.
     *
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteSubscription(string $subscriptionUuid): bool
    {
        return $this->subscriptionRepository->deleteByUuid($subscriptionUuid);
    }
}
