<?php

namespace App\Repositories;

use App\DTO\PushSubscriptions\RemovePushSubscriptionData;
use App\DTO\PushSubscriptions\StorePushSubscriptionData;
use App\Models\PushSubscription;

/**
 * Encapsulates persistence operations for browser push subscriptions.
 */
class PushSubscriptionRepository
{
    /**
     * Create or update a stored push subscription for one user.
     *
     * @param StorePushSubscriptionData $data
     * @return void
     */
    public function store(StorePushSubscriptionData $data): void
    {
        PushSubscription::query()->updateOrCreate(
            [
                'user_id' => $data->userId,
                'endpoint' => $data->endpoint,
            ],
            [
                'public_key' => $data->publicKey,
                'auth_token' => $data->authToken,
            ]
        );
    }

    /**
     * Delete a stored push subscription for one user and endpoint.
     *
     * @param RemovePushSubscriptionData $data
     * @return void
     */
    public function remove(RemovePushSubscriptionData $data): void
    {
        PushSubscription::query()
            ->where('user_id', $data->userId)
            ->where('endpoint', $data->endpoint)
            ->delete();
    }
}
