<?php

namespace App\Services;

use App\Repositories\StateRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class StateService
{
    /**
     * @var StateRepository Repository for interacting with the state data.
     */
    protected $stateRepository;

    /**
     * StateService constructor
     * @param StateRepository $stateRepository The repository for interacting with state data.
     */
    public function __construct(StateRepository $stateRepository)
    {
        $this->stateRepository = $stateRepository;
    }

    /**
     * Get the query builder for state.
     * @return Builder
     */
    public function getStatesQuery(): Builder
    {
        return $this->stateRepository->query();
    }

    /**
     * Create a new state.
     * @param array $stateData The data for creating the state.
     * @return Model The created state data.
     */
    public function createState(array $stateData): Model
    {
        return $this->stateRepository->create($stateData);
    }

    /**
     * Update an existing state.
     * @param string $stateUuid The UUID of the state to be updated.
     * @param array  $stateData The data for updating the state.
     * @return bool True on successful update, false otherwise.
     */
    public function updateState(string $stateUuid, array $stateData): bool
    {
        $hasCityUpdated = true;

        if ($stateData["status"] === '0') {
            $hasCityUpdated = $this->updateRelatedTables($stateUuid);
        }

        return $hasCityUpdated && $this->stateRepository->updateByUuid($stateUuid, $stateData);
    }

    /**
     * Find a state by its UUID.
     * @param string $stateUuid The UUID of the state.
     * @return Model|null The state model or null if not found.
     */
    public function findByStateUuid(string $stateUuid): ?Model
    {
        return $this->stateRepository->findByUuid($stateUuid);
    }

    /**
     * Deleting an existing state.
     * @param string $stateUuid The Uuid of the state to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteStateByUuid(string $stateUuid): bool
    {
        return $this->stateRepository->deleteByUuid($stateUuid);
    }

    /**
     * Get all the states of a particular country
     * @param int $countryId. Id of the country to get states from.
     * @return Collection The collection of states.
     */
    public function getAllStates(int $countryId): Collection
    {
        return $this->getStatesQuery()->where("country_id", $countryId)->get();
    }

    /**
     * Update status of all the cities of a state.
     * @param string $stateUuid The UUID of the state to be updated.
     * @return bool True if value is updated. False otherwise.
     */
    private function updateRelatedTables(string $stateUuid): bool
    {
        $state = $this->findByStateUuid($stateUuid);
        return $state->cities()->update(["status" => '0']);
    }
}
