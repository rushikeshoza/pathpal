<?php

namespace App\DTO\PushSubscriptions;

/**
 * Carries the payload required to create or refresh a browser push subscription.
 */
class StorePushSubscriptionData
{
    /**
     * Create the push-subscription payload.
     *
     * @param int $userId
     * @param string $endpoint
     * @param string $publicKey
     * @param string $authToken
     */
    public function __construct(
        public readonly int $userId,
        public readonly string $endpoint,
        public readonly string $publicKey,
        public readonly string $authToken,
    ) {
    }
}
