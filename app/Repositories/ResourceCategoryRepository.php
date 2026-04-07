<?php

namespace App\Repositories;

use App\Models\ResourceCategory;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class ResourceCategoryRepository
 *
 * Repository class for interacting with the `ResourceCategory` model.
 *
 * @package App\Repositories
 */
class ResourceCategoryRepository extends BaseRepository
{
    /**
     * ResourceCategoryRepository constructor.
     *
     * @param ResourceCategory $model The underlying model for the repository.
     */
    public function __construct(ResourceCategory $model)
    {
        $this->model = $model;
    }

    /**
     * Check whether category has any sections or resources.
     *
     * @param int $categoryId
     * @return bool
     */
    public function categoryHasSectionsOrResources(int $categoryId): bool
    {
        /** @var Builder<ResourceCategory> $query */
        $query = $this->model->query()->whereKey($categoryId);

        return $query->where(function ($q): void {
            $q->whereHas('sections')
                ->orWhereHas('sections.resources');
        })->exists();
    }
}
