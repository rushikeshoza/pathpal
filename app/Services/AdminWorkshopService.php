<?php declare(strict_types=1);

namespace App\Services;

use App\Contracts\IAdminWorkshopUpdateService;
use App\Repositories\WorkshopRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

/**
 * Admin workshop orchestration: listing, CRUD, state, and delegation to focused services.
 */
class AdminWorkshopService
{
    private Carbon $now;

    /**
     * @param WorkshopRepository $workshopRepository Workshop persistence.
     * @param AdminWorkshopRecordingService $adminWorkshopRecordingService Recording uploads and S3 multipart.
     * @param AdminWorkshopCreationService $adminWorkshopCreationService Workshop creation and Zoom.
     * @param IAdminWorkshopUpdateService $adminWorkshopUpdateService Workshop update logic and asset handling.
     * @param AdminWorkshopIndexService $adminWorkshopIndexService Workshop list and status helpers.
     * @param AdminWorkshopActionService $adminWorkshopActionService Workshop mutation helpers.
     */
    public function __construct(
        private readonly WorkshopRepository $workshopRepository,
        private readonly AdminWorkshopRecordingService $adminWorkshopRecordingService,
        private readonly AdminWorkshopCreationService $adminWorkshopCreationService,
        private readonly IAdminWorkshopUpdateService $adminWorkshopUpdateService,
        private readonly AdminWorkshopIndexService $adminWorkshopIndexService,
        private readonly AdminWorkshopActionService $adminWorkshopActionService,
    ) {
        $this->now = Carbon::now();
    }

    /**
     * Get the workshops query builder for a status and optional filters.
     */
    public function getWorkshopsQuery(string $status, array $filters = []): Builder
    {
        $status = strtolower($status);
        $hasRecordingColumn = $this->adminWorkshopRecordingService->hasRecordingColumn();

        $query = $this->workshopRepository->getWorkshopsQuery(
            $status,
            $this->now,
            $hasRecordingColumn,
            $filters
        );

        return $this->workshopRepository->addWorkshopAverageRatingToQuery($query);
    }

    /**
     * Find a workshop with related counts.
     */
    public function findWorkshop(int $id): ?object
    {
        $workshop = $this->workshopRepository->findWithCounts($id);
        if ($workshop === null) {
            return null;
        }

        $summary = $this->workshopRepository->getWorkshopAverageRatingSummary($id);
        $workshop->average_rating = $summary['average_rating'];
        $workshop->reviews_count = $summary['reviews_count'];

        return $workshop;
    }

    /**
     * Determine the current workshop state.
     */
    public function getWorkshopState(object $workshop): string
    {
        return $this->adminWorkshopIndexService->getWorkshopState(
            $workshop,
            $this->adminWorkshopRecordingService->hasRecordingColumn(),
            $this->now
        );
    }

    /**
     * Determine the booking status for a workshop.
     */
    public function getBookingStatus(object $workshop): string
    {
        return $this->adminWorkshopIndexService->getBookingStatus(
            $workshop,
            $this->adminWorkshopRecordingService->hasRecordingColumn(),
            $this->now
        );
    }

    /**
     * Cancel a workshop by ID.
     */
    public function cancelWorkshop(int $id): bool
    {
        return $this->adminWorkshopActionService->cancelWorkshop($id);
    }

    /**
     * Delete a workshop by ID.
     */
    public function deleteWorkshop(int $id): bool
    {
        return $this->adminWorkshopActionService->deleteWorkshop($id);
    }

    /**
     * Delete a workshop from admin panel with business-rule checks.
     *
     * @return array{ok: bool, message: string}
     */
    public function deleteWorkshopAdmin(int $workshopId): array
    {
        return $this->adminWorkshopActionService->deleteWorkshopAdmin($workshopId);
    }

    /**
     * Update workshop details and upload assets when provided.
     */
    public function updateWorkshop(
        int $id,
        array $data,
        ?UploadedFile $workshopImage,
        ?UploadedFile $preRecordedVideo
    ): bool {
        return $this->adminWorkshopUpdateService->updateWorkshop($id, $data, $workshopImage, $preRecordedVideo);
    }

    /**
     * Toggle featured status for a workshop.
     */
    public function toggleFeatured(int $id): bool
    {
        return $this->adminWorkshopActionService->toggleFeatured($id, $this->now);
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
    public function getWorkshopIndexData(string $statusInput, ?int $coachId, ?string $coachUuid): array
    {
        return $this->adminWorkshopIndexService->getWorkshopIndexData($statusInput, $coachId, $coachUuid);
    }

    /**
     * Fetch filter options for the admin workshop listing.
     */
    public function getFilterOptions(): array
    {
        return $this->adminWorkshopIndexService->getFilterOptions();
    }

    /**
     * Create and persist a workshop, uploading assets and creating Zoom meetings as needed.
     *
     * @throws \App\Exceptions\ZoomServiceException
     */
    public function createWorkshop(array $data, ?UploadedFile $workshopImage, ?UploadedFile $preRecordedVideo): object
    {
        return $this->adminWorkshopCreationService->createWorkshop($data, $workshopImage, $preRecordedVideo);
    }

    /**
     * Get query for admin booking management listing.
     */
    public function getBookingManagementQuery(): Builder
    {
        return $this->workshopRepository->getWorkshopsForBookingManagementQuery();
    }

    /**
     * Get booked users for a specific workshop.
     *
     * @return Collection<int, object>
     */
    public function getWorkshopBookedUsers(int $workshopId): Collection
    {
        return $this->workshopRepository->getWorkshopBookingsWithUsers($workshopId);
    }

    /**
     * Get query for a workshop booked users datatable.
     */
    public function getWorkshopBookedUsersQuery(int $workshopId): Builder
    {
        return $this->workshopRepository->getWorkshopBookedUsersQuery($workshopId);
    }

}
