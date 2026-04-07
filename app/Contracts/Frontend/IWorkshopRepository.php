<?php declare(strict_types=1);
// app/Contracts/Frontend/IWorkshopRepository.php

namespace App\Contracts\Frontend;

use App\Enums\DatabaseWorkshopBookingStatusEnum;
use App\Models\Workshop;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Collection;

/**
 * Interface IWorkshopRepository
 *
 * Contract for frontend workshop data operations.
 *
 * @package App\Contracts\Frontend
 */
interface IWorkshopRepository
{
    /**
     * Get paginated dates for published workshops.
     *
     * @param int $page
     * @param int $perPage
     * @param string $timezone
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\Paginator
     */
    public function getPaginatedDates(
        int $page,
        int $perPage,
        string $timezone,
        array $filters = []
    ): Paginator;

    /**
     * Get total counts for workshops on specific dates.
     *
     * @param array $dates
     * @param string $timezone
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function getWorkshopsCountsForDates(
        array $dates,
        string $timezone,
        array $filters = []
    ): Collection;

    /**
     * Get workshops for specific dates.
     *
     * @param array $dates
     * @param string $timezone
     * @param array $filters
     * @param int|null $limitPerDate
     * @return \Illuminate\Support\Collection
     */
    public function getWorkshopsForDates(
        array $dates,
        string $timezone,
        array $filters = [],
        ?int $limitPerDate = null
    ): Collection;

    /**
     * Get workshops for a specific date (paginated).
     *
     * @param string $date
     * @param string $timezone
     * @param int $page
     * @param int $perPage
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\Paginator
     */
    public function getPaginatedWorkshopsByDate(
        string $date,
        string $timezone,
        int $page,
        int $perPage,
        array $filters = []
    ): Paginator;

    /**
     * Find a workshop by its UUID.
     *
     * @param string $uuid
     * @param array $columns
     * @param array $relations
     * @param array $appends
     * @return \App\Models\Workshop|null
     */
    public function findByUuid(
        string $uuid,
        array $columns = ['*'],
        array $relations = [],
        array $appends = []
    ): ?Workshop;

    /**
     * Get all workshop categories.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getCategories(): Collection;

    /**
     * Get all active coaches.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getCoaches(): Collection;

    /**
     * Get remaining free workshop credits for a user.
     *
     * @param int|null $userId
     * @return int
     */
    public function getUserCredits(?int $userId): int;

    /**
     * Get the number of bookings for a workshop.
     *
     * @param int $workshopId
     * @return int
     */
    public function getWorkshopBookedCount(int $workshopId): int;

    /**
     * Find a workshop by its Zoom meeting ID.
     *
     * @param  string  $zoomMeetingId
     * @return \App\Models\Workshop|null
     */
    public function findByZoomMeetingId(string $zoomMeetingId): ?\App\Models\Workshop;
    /**
     * Get featured workshops for the dashboard.
     *
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    public function getFeaturedWorkshops(int $limit = 8): Collection;

    /**
     * Get upcoming workshops for the dashboard.
     *
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    public function getUpcomingWorkshops(int $limit = 8): Collection;

    /**
     * Get archived workshops for a user, optionally filtered.
     *
     * @param int   $userId
     * @param int   $perPage
     * @param int   $page
     * @param array $filters search/category_id/coach_id
     * @return \Illuminate\Contracts\Pagination\Paginator
     */
    public function getArchivedWorkshops(int $userId, int $perPage, int $page, array $filters = []): Paginator;

    /**
     * Get paginated categories that have archived workshops for the given user.
     *
     * @param int $userId
     * @param int $perPage
     * @param int $page
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\Paginator
     */
    public function getPaginatedArchivedCategories(int $userId, int $perPage, int $page, array $filters = []): Paginator;


    /**
     * Check if a user has any archived workshops.
     *
     * @param int $userId
     * @return bool
     */
    public function hasArchivedWorkshops(int $userId): bool;
}
