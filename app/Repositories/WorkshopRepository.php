<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\WorkshopBooking;
use App\Models\Workshop;
use App\Repositories\Workshop\WorkshopBookingStatusFilterSupport;
use App\Repositories\Workshop\WorkshopReviewAggregationRepositorySupport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class WorkshopRepository
 *
 * Repository class for interacting with the `Workshop` model.
 *
 * @package App\Repositories
 */
class WorkshopRepository extends BaseRepository
{
    /**
     * WorkshopRepository constructor.
     *
     * @param Workshop $model
     */
    public function __construct(
        Workshop $model,
        private readonly WorkshopBookingStatusFilterSupport $workshopBookingStatusFilterSupport,
        private readonly WorkshopReviewAggregationRepositorySupport $workshopReviewAggregationRepositorySupport
    )
    {
        parent::__construct($model);
    }

    /**
     * Build the base query with relations and counts.
     *
     * @return Builder
     */
    public function queryWithCounts(): Builder
    {
        return $this->query()
            ->with(['coach', 'category', 'timezoneRef'])
            ->withCount([
            'bookings as participant_count' => function ($query) {
            $query->whereNull('deleted_at');
        },
        ]);
    }

    /**
     * Get the workshop query by status.
     *
     * @param string $status
     * @param Carbon $now
     * @param bool $hasRecordingColumn
     *
     * @return Builder
     */
    public function getWorkshopsQuery(
        string $status,
        Carbon $now,
        bool $hasRecordingColumn,
        array $filters = []
        ): Builder
    {
        $query = $this->queryWithCounts();

        if ($status === 'archived') {
            if (!$hasRecordingColumn) {
                $query->whereRaw('1=0');
            } else {
                $query
                    ->whereNotNull('recording_uploaded_at')
                    ->whereNotNull('end_time')
                    ->where('end_time', '<', $now);
            }
        } elseif ($status === 'past') {
            $query
                ->whereNotNull('start_time')
                ->where('start_time', '<=', $now)
                ->when($hasRecordingColumn, function ($query) use ($now) {
                $query->where(function ($query) use ($now) {
                        $query->whereNull('recording_uploaded_at')
                            ->orWhere('end_time', '>=', $now);
                    }
                    );
                });
        } else {
            $query
                ->whereNotNull('start_time')
                ->where('start_time', '>', $now);
        }

        $this->workshopBookingStatusFilterSupport->applyFilters($query, $filters, $now, $hasRecordingColumn);

        return $query;
    }

    /**
     * Find a workshop with counts by id.
     *
     * @param int $id
     *
     * @return Workshop|null
     */
    public function findWithCounts(int $id): ?Workshop
    {
        return $this->queryWithCounts()->find($id);
    }

    /**
     * Add workshop average rating and review count to the workshop query.
     *
     * Shows aggregated values for each workshop row using a single join/subquery.
     *
     * @param Builder $query
     * @return Builder
     */
    public function addWorkshopAverageRatingToQuery(Builder $query): Builder
    {
        return $this->workshopReviewAggregationRepositorySupport->addWorkshopAverageRatingToQuery($query);
    }

    /**
     * Get workshop average rating summary.
     *
     * @param int $workshopId
     * @return array{average_rating: float|null, reviews_count: int}
     */
    public function getWorkshopAverageRatingSummary(int $workshopId): array
    {
        return $this->workshopReviewAggregationRepositorySupport->getWorkshopAverageRatingSummary($workshopId);
    }

    /**
     * Clear featured flag for all workshops.
     *
     * @return int
     */
    public function clearFeatured(): int
    {
        return $this->query()->update(['is_featured' => false]);
    }

    /**
     * Update featured flag for a workshop.
     *
     * @param int $id
     * @param bool $isFeatured
     *
     * @return bool
     */
    public function updateFeatured(int $id, bool $isFeatured): bool
    {
        return $this->updateByIdSafe($id, ['is_featured' => $isFeatured]);
    }

    /**
     * Update a workshop by id without throwing.
     *
     * @param int $id
     * @param array $payload
     *
     * @return bool
     */
    public function updateByIdSafe(int $id, array $payload): bool
    {
        return $this->model->whereKey($id)->update($payload) > 0;
    }

    /**
     * Get booked user email addresses for a workshop.
     *
     * @param int $workshopId The workshop ID.
     * @return array<int, string>
     */
    public function getBookedUserEmails(int $workshopId): array
    {
        return DB::table('workshop_bookings as wb')
            ->join('users as u', 'u.id', '=', 'wb.user_id')
            ->where('wb.workshop_id', $workshopId)
            ->whereNull('wb.deleted_at')
            ->whereNull('u.deleted_at')
            ->distinct()
            ->pluck('u.email')
            ->filter(fn($email) => is_string($email) && $email !== '')
            ->values()
            ->all();
    }

    /**
     * Check whether a category has non-deleted assigned workshops.
     */
    public function hasAssignedWorkshopsByCategoryId(int $categoryId): bool
    {
        return $this->query(['id'])
            ->where('category_id', $categoryId)
            ->whereNull('deleted_at')
            ->exists();
    }

    /**
     * Get base query for booking management listing.
     */
    public function getWorkshopsForBookingManagementQuery(): Builder
    {
        return $this->query()
            ->select(['id', 'title', 'max_capacity', 'start_time', 'end_time', 'coach_id', 'created_at'])
            ->with(['coach:id,coach_name'])
            ->withCount([
                'bookings as participant_count' => function (Builder $query): void {
                    $query->whereNull('deleted_at')->where('status', 'BOOKED');
                },
            ])
            ->orderByDesc('start_time');
    }

    /**
     * Get workshop bookings with booked users.
     *
     * @return Collection<int, WorkshopBooking>
     */
    public function getWorkshopBookingsWithUsers(int $workshopId): Collection
    {
        return WorkshopBooking::query()
            ->with(['user:id,first_name,last_name,email'])
            ->where('workshop_id', $workshopId)
            ->where('status', 'BOOKED')
            ->whereNull('deleted_at')
            ->orderByDesc('booked_at')
            ->get();
    }

    /**
     * Get booked users base query for a workshop participant list.
     */
    public function getWorkshopBookedUsersQuery(int $workshopId): Builder
    {
        return WorkshopBooking::query()
            ->select([
                'workshop_bookings.id',
                'workshop_bookings.booking_type',
                'workshop_bookings.booked_at',
                'users.email as user_email',
                DB::raw(
                    "trim(coalesce(users.first_name, '') || ' ' || coalesce(users.last_name, '')) as user_name"
                ),
            ])
            ->leftJoin('users', 'users.id', '=', 'workshop_bookings.user_id')
            ->where('workshop_bookings.workshop_id', $workshopId)
            ->where('workshop_bookings.status', 'BOOKED')
            ->whereNull('workshop_bookings.deleted_at');
    }

    /**
     * Validate workshop selection for Resources (must be a past workshop with pre-recorded video).
     *
     * @param int $workshopId
     *
     * @return bool
     */
    public function isValidPastWorkshopForResource(int $workshopId): bool
    {
        return $this->query(['id'])
            ->whereKey($workshopId)
            ->whereNotNull('pre_recorded_video_path')
            ->whereNotNull('end_time')
            ->where('end_time', '<', now())
            ->exists();
    }

    /**
     * Get featured workshops for the dashboard.
     *
     * @param int $limit
     * @return Collection<int, Workshop>
     */
    public function getFeaturedWorkshops(int $limit = 8): Collection
    {
        return $this->queryWithCounts()
            ->where('is_featured', true)
            ->where('status', 'ACTIVE')
            ->orderBy('start_time', 'asc')
            ->limit($limit)
            ->get();
    }
}
