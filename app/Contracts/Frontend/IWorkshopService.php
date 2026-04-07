<?php declare(strict_types=1);
// app/Contracts/Frontend/IWorkshopService.php

namespace App\Contracts\Frontend;

use App\DTO\Frontend\WorkshopSearchCriteriaDTO;

use Illuminate\Support\Collection;

/**
 * Interface IWorkshopService
 *
 * Contract for frontend workshop business logic.
 *
 * @package App\Contracts\Frontend
 */
interface IWorkshopService
{
    /**
     * Get grouped published workshops using DATE-BASED pagination.
     *
     * @param \App\DTO\Frontend\WorkshopSearchCriteriaDTO $criteria
     * @return array
     */
    public function getPaginatedListing(\App\DTO\Frontend\WorkshopSearchCriteriaDTO $criteria): array;

    /**
     * Get all workshops for a specific date and timezone (paginated).
     *
     * @param \App\DTO\Frontend\WorkshopSearchCriteriaDTO $criteria
     * @param string $date
     * @return array
     */
    public function getWorkshopsByDate(WorkshopSearchCriteriaDTO $criteria, string $date): array;

    /**
     * Get a single workshop by its UUID with calculated states.
     *
     * @param int $userId
     * @param string $uuid
     * @param string|null $now
     * @return array|null
     */
    public function getWorkshopByUuid(?int $userId, string $uuid, ?string $now = null): ?array;

    /**
     * Get listing filters (categories and coaches).
     *
     * @return array
     */
    public function getListingFilters(): array;

    /**
     * Get featured workshops for the dashboard.
     *
     * @param int|null $userId
     * @param int $limit
     * @return Collection
     */
    public function getFeaturedWorkshops(?int $userId, int $limit = 1): Collection;

    /**
     * Get upcoming workshops for the dashboard.
     *
     * @param int|null $userId
     * @param int $limit
     * @return Collection
     */
    public function getUpcomingWorkshops(?int $userId, int $limit = 8): Collection;

    /**
     * Get grouped archived workshops paginated by category.
     *
     * @param int $userId
     * @param int $page
     * @param int $perPage
     * @param array $filters
     * @return array
     */
    public function getArchivedWorkshopsGroupedByCategoryPaginator(int $userId, int $page, int $perPage, array $filters = []): array;

    /**
     * Check if a user has any archived workshops.
     *
     * @param int $userId
     * @return bool
     */
    public function hasArchivedWorkshops(int $userId): bool;
}
