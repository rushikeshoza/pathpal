<?php declare(strict_types=1);

namespace App\Services;

use App\Repositories\CountryRepository;
use App\Repositories\StateRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CountryService
{
    /**
     * @var CountryRepository Repository for interacting with the country data.
     */
    protected $countryRepository;

    /**
     * @var StateRepository
     */
    protected $stateRepository;

    /**
     * CountryService constructor
     * @param CountryRepository $countryRepository The repository for interacting with country data.
     * @param StateRepository   $stateRepository   The repository for interacting with state data.
     */
    public function __construct(CountryRepository $countryRepository, StateRepository $stateRepository)
    {
        $this->countryRepository = $countryRepository;
        $this->stateRepository = $stateRepository;
    }

    /**
     * Get the query builder for country.
     * @return Builder
     */
    public function getCountriesQuery(): Builder
    {
        return $this->countryRepository->query();
    }

    /**
     * Get all countries.
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->countryRepository->getAll();
    }

    /**
     * Create a new country.
     * @param array $countryData The data for creating the country.
     * @return Model The created country data.
     */
    public function createCountry(array $countryData): Model
    {
        return $this->countryRepository->create($countryData);
    }

    /**
     * Update an existing country.
     * @param string $countryUuid The UUID of the country to be updated.
     * @param array  $countryData The data for updating the country.
     * @return bool True on successful update, false otherwise.
     */
    public function updateCountry(string $countryUuid, array $countryData): bool
    {
        $hasStatusUpdated = true;

        if ($countryData["status"] === '0') {
            $hasStatusUpdated = $this->updateRelatedTables($countryUuid);
        }

        return $hasStatusUpdated && $this->countryRepository->updateByUuid($countryUuid, $countryData);
    }

    /**
     * Update status of all the states and cities of a country.
     * @param string $countryUuid The UUID of the country to be updated.
     * @return bool True if value is updated. False otherwise.
     */
    private function updateRelatedTables(string $countryUuid)
    {
        $country = $this->findByCountryUuid($countryUuid);
        $statesUpdated = $country->states()->update(["status" => '0']);
        $citiesUpdated = $country->cities()->update(["status" => '0']);
        return $statesUpdated && $citiesUpdated;
    }

    /**
     * Find a country by its UUID.
     * @param string $countryUuid The UUID of the country.
     * @return Model|null The country model or null if not found.
     */
    public function findByCountryUuid(string $countryUuid): ?Model
    {
        return $this->countryRepository->findByUuid($countryUuid);
    }

    /**
     * Find a list of states by its country's UUID.
     * @param string $countryUuid The UUID of the country.
     * @return Collection|null The country model or null if not found.
     */
    public function findStatesFromCountryUuid(string $countryUuid): ?Collection
    {
        $country = $this->countryRepository->query()->where('uuid', $countryUuid)->first();

        if (!$country) {
            return collect();
        }

        return $this->stateRepository->query()->where('country_id', $country->id)->get();
    }

    /**
     * Deleting an existing country.
     * @param string $countryUuid The Uuid of the country to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteCountryByUuid(string $countryUuid): bool
    {
        return $this->countryRepository->deleteByUuid($countryUuid);
    }
}
