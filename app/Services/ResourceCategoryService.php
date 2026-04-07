<?php

namespace App\Services;

use DomainException;
use App\Repositories\ResourceCategoryRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ResourceCategoryService
{
    /**
     * @var ResourceCategoryRepository The repository for dealing with resource category data.
     */
    protected $resourceCategoryRepository;

    /**
        * @param ResourceCategoryRepository $resourceCategoryRepository
          The repository for interacting with resource category data.
     */
    public function __construct(ResourceCategoryRepository $resourceCategoryRepository)
    {
        $this->resourceCategoryRepository = $resourceCategoryRepository;
    }

    /**
     * Get the query builder for resource category.
     * @return Builder
     */
    public function getResourceCategoriesQuery(): Builder
    {
        return $this->resourceCategoryRepository->query();
    }

    /**
     * Get category options for dropdowns.
     *
     * @return Collection
     */
    public function getCategoryOptions(): Collection
    {
        return $this->resourceCategoryRepository
            ->query(['id', 'name'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Create a new resource category.
     * @param array $resourceCategoryData The data for creating the resource category.
     * @return Model The created resource category data.
     */
    public function createResourceCategory(array $resourceCategoryData): Model
    {
        return $this->resourceCategoryRepository->create($resourceCategoryData);
    }

    /**
     * Update an existing resource category.
     * @param string $resourceCategoryUuid The UUID of the resource category to be updated.
     * @param array  $resourceCategoryData The data for updating the resource category.
     * @return bool True on successful update, false otherwise.
     */
    public function updateResourceCategory(string $resourceCategoryUuid, array $resourceCategoryData): bool
    {
        return $this->resourceCategoryRepository->updateByUuid($resourceCategoryUuid, $resourceCategoryData);
    }

    /**
     * Find a resource category by its UUID.
     * @param string $uuid The UUID of the resource category.
     * @return Model|null The resource category model or null if not found.
     */
    public function findByResourceCategoryUuid(string $uuid): ?Model
    {
        return $this->resourceCategoryRepository->findByUuid($uuid);
    }

    /**
     * Deleting an existing resource category.
     * @param string $resourceCategoryUuid The Uuid of the resource category to be deleted.
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteResourceCategoryByUuid(string $resourceCategoryUuid): bool
    {
        $category = $this->resourceCategoryRepository->findByUuid($resourceCategoryUuid);
        if (! $category) {
            return false;
        }

        $hasRelations = $this->resourceCategoryRepository->categoryHasSectionsOrResources((int) $category->id);
        if ($hasRelations) {
            throw new DomainException(trans('resourceCategory.delete_not_allowed'));
        }

        return $this->resourceCategoryRepository->deleteByUuid($resourceCategoryUuid);
    }
}
