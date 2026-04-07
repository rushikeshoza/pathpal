<?php declare(strict_types=1);

namespace App\Repositories;

use App\Enums\WorkshopCategoryStatusEnum;
use App\Models\WorkshopCategory;
use Illuminate\Database\Eloquent\Collection;

class WorkshopCategoryRepository extends BaseRepository
{
    /**
     * @param WorkshopCategory $model The underlying model for category repository.
     */
    public function __construct(WorkshopCategory $model)
    {
        $this->model = $model;
    }

    /**
     * Get active categories sorted by name.
     */
    public function getActiveOptions(): Collection
    {
        return $this->query(['id', 'name'])
            ->where('status', WorkshopCategoryStatusEnum::ACTIVE->value)
            ->orderBy('name')
            ->get();
    }

    /**
     * Check whether category exists by ID.
     */
    public function existsById(int $categoryId): bool
    {
        return $this->query(['id'])->whereKey($categoryId)->exists();
    }

}
