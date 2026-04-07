<?php declare(strict_types=1);
// app/Repositories/Frontend/WorkshopRepository.php

namespace App\Repositories\Frontend;

use App\Contracts\Frontend\IWorkshopRepository;
use App\Enums\DatabaseWorkshopBookingStatusEnum;
use App\Models\Workshop;
use App\Models\WorkshopBooking;
use App\Repositories\BaseRepository;
use App\Enums\WorkshopStatusEnum;
use App\Models\WorkshopCategory;
use App\Models\Coach;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

/**
 * Class WorkshopRepository
 *
 * Repository for frontend workshop operations.
 *
 * @package App\Repositories\Frontend
 */
class WorkshopRepository extends BaseRepository implements IWorkshopRepository
{
    use \App\Repositories\Traits\HasWorkshopFilters;

    /**
     * WorkshopRepository constructor.
     *
     * @param Workshop $model
     */
    public function __construct(Workshop $model)
    {
        $this->model = $model;
    }

    /**
     * Build the base query for published workshops.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function getPublishedQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->model->newQuery()
            ->where('status', '=', WorkshopStatusEnum::Published->value)
            ->where('end_time', '>', now());
    }

    /**
     * @inheritDoc
     */
    public function getPaginatedDates(
        int $page,
        int $perPage,
        string $timezone,
        array $filters = []
        ): \Illuminate\Contracts\Pagination\Paginator
    {
        $query = $this->getPublishedQuery();
        $this->applyAllFilters($query, $filters);

        $tz = $query->getConnection()->getPdo()->quote($timezone);
        $sql = "DATE(start_time AT TIME ZONE 'UTC' AT TIME ZONE $tz)";

        return $query->selectRaw("$sql as d")
            ->groupByRaw($sql)
            ->orderBy('d', 'asc')
            ->simplePaginate($perPage, [], 'page', $page);
    }

    /**
     * @inheritDoc
     */
    public function getWorkshopsCountsForDates(
        array $dates,
        string $timezone,
        array $filters = []
        ): \Illuminate\Support\Collection
    {
        if (empty($dates)) {
            return collect();
        }

        $query = $this->getPublishedQuery();
        $this->applyAllFilters($query, $filters);

        $tz = $query->getConnection()->getPdo()->quote($timezone);
        $placeholders = implode(',', array_fill(0, count($dates), '?'));
        $sql = "DATE(start_time AT TIME ZONE 'UTC' AT TIME ZONE $tz)";

        return $query
            ->whereRaw("$sql IN ($placeholders)", $dates)
            ->groupByRaw($sql)
            ->selectRaw("$sql as date, count(*) as total")
            ->pluck('total', 'date');
    }

    /**
     * @inheritDoc
     */
    public function getWorkshopsForDates(
        array $dates,
        string $timezone,
        array $filters = [],
        ?int $limitPerDate = null
        ): \Illuminate\Support\Collection
    {
        if (empty($dates)) {
            return collect();
        }

        $allWorkshops = collect();
        $tz = $this->model->getConnection()->getPdo()->quote($timezone);
        $sql = "DATE(start_time AT TIME ZONE 'UTC' AT TIME ZONE $tz)";

        foreach ($dates as $date) {
            $query = $this->getPublishedQuery()
                ->with(['coach'])
                ->whereRaw("$sql = ?", [$date]);

            $this->applyAllFilters($query, $filters);

            $query->orderBy('start_time', 'asc');

            if ($limitPerDate) {
                $query->limit($limitPerDate);
            }

            $allWorkshops->put($date, $query->get());
        }

        return $allWorkshops;
    }

    /**
     * @inheritDoc
     */
    public function getPaginatedWorkshopsByDate(
        string $date,
        string $timezone,
        int $page,
        int $perPage,
        array $filters = []
        ): \Illuminate\Contracts\Pagination\Paginator
    {
        $tz = $this->model->getConnection()->getPdo()->quote($timezone);
        $sql = "DATE(start_time AT TIME ZONE 'UTC' AT TIME ZONE $tz)";
        $query = $this->getPublishedQuery()
            ->with(['coach'])
            ->whereRaw("$sql = ?", [$date]);

        $this->applyAllFilters($query, $filters);

        return $query->orderBy('start_time', 'asc')
            ->simplePaginate($perPage, ['*'], 'page', $page);
    }

    /**
     * @inheritDoc
     */
    public function findByUuid(
        string $uuid,
        array $columns = ['*'],
        array $relations = ['coach.specialities', 'category'],
        array $appends = []
        ): ?Workshop
    {
        $workshop = $this->model->newQuery()
            ->select($columns)
            ->with($relations)
            ->whereRaw('uuid = ?', [$uuid])
            ->first();

        if ($workshop && !empty($appends)) {
            $workshop->append($appends);
        }

        return $workshop;
    }

    /**
     * @inheritDoc
     */
    public function getCategories(): \Illuminate\Support\Collection
    {
        return WorkshopCategory::query()
            ->select(['id', 'name', 'uuid'])
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function getCoaches(): \Illuminate\Support\Collection
    {
        return Coach::query()
            ->select(['id', 'uuid', 'coach_name'])
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function getUserCredits(?int $userId): int
    {
        if ($userId === null) {
            return 0;
        }

        $subscription = \App\Models\UserSubscription::where('user_id', '=', $userId)
            ->where('status', '=', 'ACTIVE')
            ->with('subscriptionPlan')
            ->first();

        if (!$subscription || !$subscription->subscriptionPlan) {
            return 0;
        }

        return max(0, $subscription->subscriptionPlan->free_workshops - $subscription->free_workshops_used);
    }

    /**
     * @inheritDoc
     */
    public function getWorkshopBookedCount(int $workshopId): int
    {
        $workshop = $this->model->find($workshopId);
        return $workshop ? (int)$workshop->occupied_capacity : 0;
    }

    /**
     * Apply all filters from the trait and custom ones.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filters
     * @return void
     */
    protected function applyAllFilters(\Illuminate\Database\Eloquent\Builder $query, array $filters): void
    {
        $this->applySearch($query, $filters['search'] ?? null);
        $this->applyCategoryFilter($query, $filters['category_id'] ?? null);
        $this->applyCoachFilter($query, $filters['coach_id'] ?? null);
    }

    /**
     * Find a workshop with a database lock.
     *
     * @param int $id
     * @return Workshop
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    /**
     * @inheritDoc
     */
    public function findWithLock(int $id): Workshop
    {
        /** @var Workshop */
        return $this->model->newQuery()->lockForUpdate()->findOrFail($id);
    }

    /**
     * @inheritDoc
     */
    public function getFeaturedWorkshops(int $limit = 8): \Illuminate\Support\Collection
    {
        return $this->getPublishedQuery()
            ->with(['coach'])
            ->where('is_featured', '=', true)
            ->orderBy('start_time', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function getUpcomingWorkshops(int $limit = 8): \Illuminate\Support\Collection
    {
        return $this->getPublishedQuery()
            ->with(['coach'])
            ->where('is_featured', '=', false)
            ->orderBy('start_time', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Find a workshop by its Zoom meeting ID.
     *
     * @param  string  $zoomMeetingId
     * @return Workshop|null
     */
    public function findByZoomMeetingId(string $zoomMeetingId): ?Workshop
    {
        return $this->model->newQuery()
            ->where('zoom_meeting_id', $zoomMeetingId)
            ->first();
    }

    /**
     * @inheritDoc
     */
    public function getArchivedWorkshops(int $userId, int $perPage, int $page, array $filters = []): Paginator
    {
        $query = $this->applyArchivedConstraints($this->model->newQuery(), $userId)
            ->with(['coach']);

        $this->applyAllFilters($query, $filters);

        return $query->orderBy('start_time', 'desc')
            ->simplePaginate($perPage, ['*'], 'page', $page);
    }

    /**
     * @inheritDoc
     */
    public function hasArchivedWorkshops(int $userId): bool
    {
        return $this->applyArchivedConstraints($this->model->newQuery(), $userId)->exists();
    }

    /**
     * @inheritDoc
     */
    public function getPaginatedArchivedCategories(int $userId, int $perPage, int $page, array $filters = []): Paginator
    {
        $query = WorkshopCategory::query()
            ->whereHas('workshops', function ($q) use ($userId, $filters) {
                $this->applyArchivedConstraints($q, $userId);
                $this->applyAllFilters($q, $filters);
            });

        return $query->orderBy('name', 'asc')->simplePaginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Apply base constraints for archived workshops.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function applyArchivedConstraints($query, int $userId): \Illuminate\Database\Eloquent\Builder
    {
        return $query->whereHas('bookings', function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->whereIn('status', [
                      DatabaseWorkshopBookingStatusEnum::BOOKED->value,
                        DatabaseWorkshopBookingStatusEnum::COMPLETED->value,
                    ]);
            })
            ->where(function ($q) {
                $q->where(function ($sq) {
                    $sq->where('end_time', '<', now())
                        ->where('status', WorkshopStatusEnum::Published->value);
                })
                ->orWhere('status', WorkshopStatusEnum::Completed->value);
            })
            ->with(['reviews' => function($q) use ($userId) {
                $q->where('user_id', $userId);
            }]);
    }


}
