<?php

namespace App\Services;

use App\Repositories\CmsRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CmsService
 * Service class for managing CRUD operations of cms
 * @package App\Services
 */
class CmsService
{
    /**
     * @var CmsRepository Repository for interacting with the cms data
     */
    protected $cmsRepository;

    /**
     * CmsService constructor.
     * @param CmsRepository $cmsRepository The repository for interacting with cms data.
     */
    public function __construct(CmsRepository $cmsRepository)
    {
        $this->cmsRepository = $cmsRepository;
    }

    /**
     * Create a new CMS.
     * @param array $cmsData The data for creating the cms.
     * @return Model The created cms data.
     */
    public function createCms(array $cmsData): Model
    {
        return $this->cmsRepository->create($cmsData);
    }

    /**
     * Get the query builder for cms.
     * @return Builder
     */
    public function getCmsQuery(): Builder
    {
        return $this->cmsRepository->query();
    }

    /**
     * Find an CMS by their UUID.
     * @param string $uuid The UUID of the CMS.
     * @return Model|null The CMS model or null if not found.
     */
    public function findByCmsUuid(string $uuid): ?Model
    {
        return $this->cmsRepository->findByUuid($uuid);
    }

    /**
     * Update an existing CMS.
     * @param string $cmsUuid The UUID of the CMS to be updated.
     * @param array  $cmsData The data for updating the CMS.
     * @return bool True on successful update, false otherwise.
     */
    public function updateCms(string $cmsUuid, array $cmsData): bool
    {
        return $this->cmsRepository->updateByUuid($cmsUuid, $cmsData);
    }

    /**
     * Deleting an existing CMS.
     * @param string $cmsUuid The Uuid of the CMS to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteCmsByUuid(string $cmsUuid): bool
    {
        return $this->cmsRepository->deleteByUuid($cmsUuid);
    }
}
