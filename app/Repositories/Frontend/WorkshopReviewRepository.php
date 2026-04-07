<?php declare(strict_types=1);
// app/Repositories/Frontend/WorkshopReviewRepository.php

namespace App\Repositories\Frontend;

use App\Models\WorkshopReview;
use App\Repositories\BaseRepository;

/**
 * Class WorkshopReviewRepository
 *
 * @package App\Repositories\Frontend
 */
class WorkshopReviewRepository extends BaseRepository
{
    /**
     * WorkshopReviewRepository constructor.
     *
     * @param WorkshopReview $model
     */
    public function __construct(WorkshopReview $model)
    {
        parent::__construct($model);
    }

    /**
     * @param  int  $userId
     * @param  int  $workshopId
     * @return bool
     */
    public function hasReviewed(int $userId, int $workshopId): bool
    {
        return $this->model->where('user_id', $userId)
            ->where('workshop_id', $workshopId)
            ->exists();
    }
}
