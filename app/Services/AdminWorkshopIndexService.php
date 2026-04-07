<?php declare(strict_types=1);

namespace App\Services;

use App\Enums\WorkshopBookingStatusEnum;
use App\Enums\WorkshopStateEnum;
use App\Enums\WorkshopStatusEnum;
use App\Repositories\CoachRepository;
use App\Repositories\WorkshopCategoryRepository;
use Carbon\Carbon;

/**
 * Admin workshop listing/index and status helpers.
 */
class AdminWorkshopIndexService
{
    /**
     * @param CoachRepository $coachRepository Coach lookup for filters.
     * @param WorkshopCategoryRepository $workshopCategoryRepository Category options for filters.
     */
    public function __construct(
        private readonly CoachRepository $coachRepository,
        private readonly WorkshopCategoryRepository $workshopCategoryRepository
    ) {
    }

    /**
     * Determine the current workshop state.
     */
    public function getWorkshopState(object $workshop, bool $hasRecordingColumn, Carbon $now): string
    {
        if ($hasRecordingColumn && $workshop->recording_uploaded_at !== null && $workshop->end_time?->lt($now)) {
            return WorkshopStateEnum::Archived->value;
        }

        if ($workshop->start_time !== null && $workshop->start_time->lte($now)) {
            return WorkshopStateEnum::Past->value;
        }

        return WorkshopStateEnum::Upcoming->value;
    }

    /**
     * Determine the booking status for a workshop.
     */
    public function getBookingStatus(object $workshop, bool $hasRecordingColumn, Carbon $now): string
    {
        $participantCount = (int) ($workshop->participant_count ?? 0);
        $capacity = (int) ($workshop->max_capacity ?? 0);

        return match (true) {
            $workshop->status === WorkshopStatusEnum::Cancelled->value => WorkshopBookingStatusEnum::Cancelled->value,
            $hasRecordingColumn
                && $workshop->recording_uploaded_at !== null
                && $workshop->end_time?->lt($now) => WorkshopBookingStatusEnum::Archived->value,
            $workshop->end_time !== null
                && $workshop->end_time->lt($now) => WorkshopBookingStatusEnum::Completed->value,
            $capacity > 0 && $participantCount >= $capacity => WorkshopBookingStatusEnum::Full->value,
            $participantCount > 0 => WorkshopBookingStatusEnum::Booked->value,
            default => WorkshopBookingStatusEnum::Available->value,
        };
    }

    /**
     * Build workshop list data for the admin index page.
     *
     * @return array{
     *     status: string,
     *     selectedCoachId: int|null,
     *     coach_id: int|null,
     *     categories: mixed,
     *     coaches: mixed
     * }
     */
    public function getWorkshopIndexData(
        string $statusInput,
        ?int $coachId,
        ?string $coachUuid
    ): array {
        $status = strtolower($statusInput);
        if (! in_array($status, ['upcoming', 'past', 'archived'], true)) {
            $status = 'upcoming';
        }

        $selectedCoachId = $coachId;
        if ($selectedCoachId === null && $coachUuid !== null && $coachUuid !== '') {
            $selectedCoachId = $this->coachRepository->findIdByUuid($coachUuid);
        }

        $filters = $this->getFilterOptions();

        return [
            'status' => $status,
            'selectedCoachId' => $selectedCoachId,
            'coach_id' => $selectedCoachId,
            'categories' => $filters['categories'],
            'coaches' => $filters['coaches'],
        ];
    }

    /**
     * Fetch filter options for the admin workshop listing.
     */
    public function getFilterOptions(): array
    {
        return [
            'categories' => $this->workshopCategoryRepository->getActiveOptions(),
            'coaches' => $this->coachRepository->getWorkshopOptions(),
        ];
    }
}

