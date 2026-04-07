<?php declare(strict_types=1);

namespace App\Services;

use App\Repositories\CityRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Repositories\StateRepository;
use Illuminate\Support\Collection;

class CityService
{
    /**
     * @var CityRepository The repository for dealing with city data.
     */
    protected $cityRepository;

    /**
     * @var StateRepository
     */
    protected $stateRepository;

    /**
     * @param CityRepository  $cityRepository  The repository for interacting with city data.
     * @param StateRepository $stateRepository The repository for interacting with state data.
     */
    public function __construct(CityRepository $cityRepository, StateRepository $stateRepository)
    {
        $this->cityRepository = $cityRepository;
        $this->stateRepository = $stateRepository;
    }

    /**
     * Get the query builder for city.
     * @return Builder
     */
    public function getCitiesQuery(): Builder
    {
        return $this->cityRepository->query();
    }

    /**
     * Create a new city.
     * @param array $cityData The data for creating the city.
     * @return Model The created city data.
     */
    public function createCity(array $cityData): Model
    {
        return $this->cityRepository->create($cityData);
    }

    /**
     * Update an existing city.
     * @param string $cityUuid The UUID of the city to be updated.
     * @param array  $cityData The data for updating the city.
     * @return bool True on successful update, false otherwise.
     */
    public function updateCity(string $cityUuid, array $cityData): bool
    {
        return $this->cityRepository->updateByUuid($cityUuid, $cityData);
    }

    /**
     * Find a city by its UUID.
     * @param string $uuid The UUID of the city.
     * @return Model|null The city model or null if not found.
     */
    public function findByCityUuid(string $uuid): ?Model
    {
        return $this->cityRepository->findByUuid($uuid);
    }

    /**
     * Deleting an existing city.
     * @param string $cityUuid The Uuid of the city to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteCityByUuid(string $cityUuid): bool
    {
        return $this->cityRepository->deleteByUuid($cityUuid);
    }

    /**
     * Get all the cities of a particular state
     * @param int $stateId Id of the state to get cities from.
     * @return Collection The collection of cities.
     */
    public function getCities(int $stateId): Collection
    {
        return $this->getCitiesQuery()->where("state_id", $stateId)->get();
    }

    public function findCitiesFromStateUuid(string $stateUuid): Collection
    {
        $state = $this->stateRepository->query()->where('uuid', $stateUuid)->first();

        if (!$state) {
            return collect();
        }

        return $this->getCitiesQuery()
            ->where("state_id", $state->id)
            ->get();
    }
}
