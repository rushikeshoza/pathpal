<?php
namespace App\Services;

use App\Repositories\SpecialityRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class SpecialityService
{
    /**
     * @var SpecialityRepository The repository for dealing with speciality data.
     */
    protected $specialityRepository;

    /**
     * @param SpecialityRepository $specialityRepository The repository for interacting with speciality data.
     */
    public function __construct(SpecialityRepository $specialityRepository)
    {
        $this->specialityRepository = $specialityRepository;
    }

    /**
     * Get the query builder for speciality.
     * @return Builder
     */
    public function getSpecialitiesQuery(): Builder
    {
        return $this->specialityRepository->query();
    }

    /**
     * Create a new speciality.
     * @param array $specialityData The data for creating the speciality.
     * @return Model The created speciality data.
     */
    public function createSpeciality(array $specialityData): Model
    {
        return $this->specialityRepository->create($specialityData);
    }

    /**
     * Get all specialities.
     * @return Collection The collection of speciality models.
     */
    public function getAllSpecialities(): Collection
    {
        return $this->specialityRepository->all();
    }

    /**
     * Update an existing speciality.
     * @param string $specialityUuid The UUID of the speciality to be updated.
     * @param array  $specialityData The data for updating the speciality.
     * @return bool True on successful update, false otherwise.
     */
    public function updateSpeciality(string $specialityUuid, array $specialityData): bool
    {
        return $this->specialityRepository->updateByUuid($specialityUuid, $specialityData);
    }

    /**
     * Find a speciality by its UUID.
     * @param string $uuid The UUID of the speciality.
     * @return Model|null The speciality model or null if not found.
     */
    public function findBySpecialityUuid(string $uuid): ?Model
    {
        return $this->specialityRepository->findByUuid($uuid);
    }

    /**
     * Deleting an existing speciality.
     * @param string $specialityUuid The Uuid of the speciality to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteSpecialityByUuid(string $specialityUuid): bool
    {
        return $this->specialityRepository->deleteByUuid($specialityUuid);
    }
}
