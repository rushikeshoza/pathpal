<?php

namespace App\DTO\PushSubscriptions;

/**
 * Carries the payload required to remove a browser push subscription.
 */
class RemovePushSubscriptionData
{
    /**
     * Create the push-subscription removal payload.
     *
     * @param int $userId
     * @param string $endpoint
     */
    public function __construct(
        public readonly int $userId,
        public readonly string $endpoint,
    ) {
    }
}
