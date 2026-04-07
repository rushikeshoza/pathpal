<?php declare(strict_types=1);

namespace App\Services;

use App\Repositories\WorkshopCategoryRepository;
use App\Repositories\WorkshopRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Admin service for workshop category management.
 */
class AdminWorkshopCategoryService
{
    /**
     * @param WorkshopCategoryRepository $workshopCategoryRepository Category data access.
     * @param WorkshopRepository $workshopRepository Workshop data access.
     */
    public function __construct(
        private readonly WorkshopCategoryRepository $workshopCategoryRepository,
        private readonly WorkshopRepository $workshopRepository
    ) {
    }

    /**
     * Query for workshop category listing.
     */
    public function getCategoriesQuery(): Builder
    {
        return $this->workshopCategoryRepository->query();
    }

    /**
     * Create a workshop category.
     */
    public function createCategory(array $data): Model
    {
        return $this->workshopCategoryRepository->create($data);
    }

    /**
     * Delete a workshop category if it has no assigned workshops.
     *
     * @return array{ok: bool, message: string}
     */
    public function deleteCategory(int $categoryId): array
    {
        if (! $this->workshopCategoryRepository->existsById($categoryId)) {
            return [
                'ok' => false,
                'message' => trans('workshop.category.messages.not_found'),
            ];
        }

        if ($this->workshopRepository->hasAssignedWorkshopsByCategoryId($categoryId)) {
            return [
                'ok' => false,
                'message' => trans('workshop.category.messages.delete_blocked_assigned'),
            ];
        }

        $deleted = $this->workshopCategoryRepository->deleteById($categoryId);

        return [
            'ok' => $deleted,
            'message' => $deleted
                ? trans('workshop.category.messages.deleted')
                : trans('common.something_wrong'),
        ];
    }
}

