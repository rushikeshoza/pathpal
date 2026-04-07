<?php

namespace App\Repositories;

use App\Models\State;

/**
 * Class StateRepository
 *
 * Repository class for interacting with the `State` model.
 *
 * @package App\Repositories
 */
class StateRepository extends BaseRepository
{
    /**
     * StateRepository constructor.
     *
     * @param State $model The underlying model for the repository.
     */
    public function __construct(State $model)
    {
        $this->model = $model;
    }
}
