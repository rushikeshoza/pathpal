<?php

namespace App\Repositories;

use App\Models\Review;

/**
 * Class ReviewRepository
 *
 * Repository class for interacting with the `Review` model.
 *
 * @package App\Repositories
 */
class ReviewRepository extends BaseRepository
{
    /**
     * ReviewRepository constructor.
     *
     * @param Review $model The underlying model for the repository.
     */
    public function __construct(Review $model)
    {
        $this->model = $model;
    }
}
