<?php

namespace App\Repositories;

use App\Models\Subscription;

/**
 * Class UserRepository
 *
 * Repository class for interacting with the `Subscription` model.
 *
 * @package App\Repositories
 */
class SubscriptionRepository extends BaseRepository
{
    /**
     * ManageSubscriptionRepository constructor.
     *
     * @param Subscription $model The underlying model for the repository.
     */
    public function __construct(Subscription $model)
    {
        $this->model = $model;
    }
}
