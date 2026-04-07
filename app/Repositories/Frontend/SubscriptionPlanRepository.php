<?php declare(strict_types=1);
// app/Repositories/Frontend/SubscriptionPlanRepository.php

namespace App\Repositories\Frontend;

use App\Models\SubscriptionPlan;
use App\Repositories\BaseRepository;

/**
 * Class SubscriptionPlanRepository
 *
 * Repository for frontend subscription plan operations.
 *
 * @package App\Repositories\Frontend
 */
class SubscriptionPlanRepository extends BaseRepository
{
    /**
     * SubscriptionPlanRepository constructor.
     *
     * @param SubscriptionPlan $model
     */
    public function __construct(SubscriptionPlan $model)
    {
        parent::__construct($model);
    }
}
