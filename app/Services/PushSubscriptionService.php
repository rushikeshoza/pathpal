<?php

namespace App\Services;

use App\DTO\PushSubscriptions\RemovePushSubscriptionData;
use App\DTO\PushSubscriptions\StorePushSubscriptionData;
use App\Repositories\PushSubscriptionRepository;

/**
 * Coordinates push-subscription workflows for the authenticated frontend user.
 */
class PushSubscriptionService
{
    /**
     * Inject the repository that persists push subscriptions.
     *
     * @param PushSubscriptionRepository $pushSubscriptionRepository
     */
    public function __construct(
        private readonly PushSubscriptionRepository $pushSubscriptionRepository,
    ) {
    }

    /**
     * Persist or refresh a browser push subscription.
     *
     * @param StorePushSubscriptionData $data
     * @return void
     */
    public function subscribe(StorePushSubscriptionData $data): void
    {
        $this->pushSubscriptionRepository->store($data);
    }

    /**
     * Remove a browser push subscription.
     *
     * @param RemovePushSubscriptionData $data
     * @return void
     */
    public function unsubscribe(RemovePushSubscriptionData $data): void
    {
        $this->pushSubscriptionRepository->remove($data);
    }
}
