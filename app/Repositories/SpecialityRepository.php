<?php
namespace App\Repositories;

use App\Models\Speciality;

/**
 * Class SpecialityRepository
 *
 * Repository class for interacting with the `Speciality` model.
 *
 * @package App\Repositories
 */
class SpecialityRepository extends BaseRepository
{
    /**
     * SpecialityRepository constructor.
     *
     * @param Speciality $model The underlying model for the repository.
     */
    public function __construct(Speciality $model)
    {
        $this->model = $model;
    }
}
