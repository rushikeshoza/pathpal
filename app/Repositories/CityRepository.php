<?php

namespace App\Repositories;

use App\Models\City;

/**
 * Class CityRepository
 *
 * Repository class for interacting with the `City` model.
 *
 * @package App\Repositories
 */
class CityRepository extends BaseRepository
{
    /**
     * CityRepository constructor.
     *
     * @param City $model The underlying model for the repository.
     */
    public function __construct(City $model)
    {
        $this->model = $model;
    }
}
