<?php

namespace App\Repositories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CountryRepository
 *
 * Repository class for interacting with the `Country` model.
 *
 * @package App\Repositories
 */
class CountryRepository extends BaseRepository
{
    /**
     * CountryRepository constructor.
     *
     * @param Country $model The underlying model for the repository.
     */
    public function __construct(Country $model)
    {
        $this->model = $model;
    }

    /**
     * Get all countries.
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->model->all();
    }
}
