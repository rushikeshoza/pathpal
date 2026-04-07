<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\ResourceSection;
use Illuminate\Support\Collection;

/**
 * Class ResourceSectionRepository
 *
 * Repository class for interacting with the `ResourceSection` model.
 *
 * @package App\Repositories
 */
class ResourceSectionRepository extends BaseRepository
{
    /**
     * ResourceSectionRepository constructor.
     *
     * @param ResourceSection $model The underlying model for the repository.
     */
    public function __construct(ResourceSection $model)
    {
        $this->model = $model;
    }

    /**
     * Check whether section has any active resources.
     *
     * @param int $sectionId
     * @return bool
     */
    public function sectionHasResources(int $sectionId): bool
    {
        return $this->model->query()
            ->whereKey($sectionId)
            ->whereHas('resources')
            ->exists();
    }

    /**
     * Get section options for dropdown.
     *
     * @param int|null $categoryId
     * @return Collection
     */
    public function getSectionOptions(?int $categoryId = null): Collection
    {
        return $this->query(['id', 'name', 'category_id', 'resource_type'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('name')
            ->get();
    }
}
