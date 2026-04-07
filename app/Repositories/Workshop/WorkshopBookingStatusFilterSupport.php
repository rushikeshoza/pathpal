<?php declare(strict_types=1);

namespace App\Repositories\Workshop;

use App\Enums\WorkshopBookingStatusEnum;
use App\Enums\WorkshopStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

/**
 * Workshop query filters for admin listing.
 */
class WorkshopBookingStatusFilterSupport
{
    /**
     * Apply admin listing filters.
     */
    public function applyFilters(Builder $query, array $filters, Carbon $now, bool $hasRecordingColumn): void
    {
        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['coach_id'])) {
            $query->where('coach_id', $filters['coach_id']);
        }

        if (! empty($filters['workshop_date'])) {
            $query->whereDate('start_time', $filters['workshop_date']);
        }

        if (! empty($filters['booking_status'])) {
            $this->applyBookingStatusFilter($query, $filters['booking_status'], $now, $hasRecordingColumn);
        }
    }

    /**
     * Apply booking status filter to workshops list query.
     */
    public function applyBookingStatusFilter(
        Builder $query,
        string $status,
        Carbon $now,
        bool $hasRecordingColumn
    ): void {
        $bookingCountSql = "(select count(*) from workshop_bookings wb"
            . " where wb.workshop_id = workshops.id and wb.deleted_at is null)";

        if ($status === WorkshopBookingStatusEnum::Cancelled->value) {
            $query->where('status', WorkshopStatusEnum::Cancelled->value);
        } elseif ($status === WorkshopBookingStatusEnum::Archived->value) {
            if (! $hasRecordingColumn) {
                $query->whereRaw('1=0');
            } else {
                $query->whereNotNull('recording_uploaded_at')
                    ->whereNotNull('end_time')
                    ->where('end_time', '<', $now);
            }
        } elseif ($status === WorkshopBookingStatusEnum::Completed->value) {
            $query->whereNotNull('end_time')
                ->where('end_time', '<', $now);

            if ($hasRecordingColumn) {
                $query->whereNull('recording_uploaded_at');
            }
        } else {
            $this->applyUpcomingBookingStatusFilter($query, $status, $now, $hasRecordingColumn, $bookingCountSql);
        }
    }

    /**
     * Apply upcoming/live booking status filter subset.
     */
    public function applyUpcomingBookingStatusFilter(
        Builder $query,
        string $status,
        Carbon $now,
        bool $hasRecordingColumn,
        string $bookingCountSql
    ): void {
        $query->where(function ($query) use ($now) {
            $query->whereNull('end_time')->orWhere('end_time', '>=', $now);
        });

        if ($hasRecordingColumn) {
            $query->whereNull('recording_uploaded_at');
        }

        if ($status === WorkshopBookingStatusEnum::Full->value) {
            $query->whereRaw($bookingCountSql . " >= workshops.max_capacity");

            return;
        }

        if ($status === WorkshopBookingStatusEnum::Booked->value) {
            $query->whereRaw($bookingCountSql . " > 0")
                ->whereRaw($bookingCountSql . " < workshops.max_capacity");

            return;
        }

        $query->whereRaw($bookingCountSql . " = 0");
    }
}

