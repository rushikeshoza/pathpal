<?php declare(strict_types=1);

// app/Services/AffirmationSlotService.php

namespace App\Services;

use App\Models\AffirmationSlot;
use App\Services\AffirmationSlot\AffirmationSlotAdminService;
use App\Services\AffirmationSlot\AffirmationSlotBulkSaveService;
use App\Services\AffirmationSlot\AffirmationSlotVideoService;
use App\Services\AffirmationSlot\AffirmationSlotZoomService;
use App\Services\Affirmation\AffirmationSlotGenerationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Affirmation slots: listing query, bulk save from generate flow, Zoom helper, delete.
 */
class AffirmationSlotService
{
    /**
     * @param AffirmationSlotGenerationService   $slotGenerationService
     * @param AffirmationSlotBulkSaveService     $bulkSaveService
     * @param AffirmationSlotAdminService        $adminService
     * @param AffirmationSlotVideoService        $videoService
     * @param AffirmationSlotZoomService         $zoomService
     */
    public function __construct(
        protected AffirmationSlotGenerationService $slotGenerationService,
        protected AffirmationSlotBulkSaveService $bulkSaveService,
        protected AffirmationSlotAdminService $adminService,
        protected AffirmationSlotVideoService $videoService,
        protected AffirmationSlotZoomService $zoomService,
    ) {
    }

    /**
     * Preview slot schedule without persisting (wall-clock H:i in API payload).
     *
     * @param array<string, mixed> $validated
     *
     * @return array{slots: list<array<string, mixed>>, total: int}
     */
    public function previewSlots(array $validated): array
    {
        return $this->slotGenerationService->preview($validated);
    }

    /**
     * Persist generated slots using a DB-first flow so S3/Zoom are never orphaned by a failed DB commit.
     *
     * Order of operations:
     * 1) Commit skeleton rows (schedule + type only; video_url and Zoom fields stay NULL). If the transaction
     *    fails, nothing was uploaded and no Zoom meetings exist—no external cleanup.
     * 2) After commit, upload videos and create Zoom meetings, then UPDATE each row. External APIs are not
     *    part of the SQL transaction; if any step fails we delete the new rows and remove partial uploads/meetings.
     *
     * Optional improvement for heavy loads: dispatch a queued Job per slot (or per batch) after step 1 so
     * uploads and Zoom calls run asynchronously; the skeleton rows would later be filled or deleted by the job.
     *
     * @param list<array<string, mixed>>                $slots
     * @param array<int|string, \Illuminate\Http\UploadedFile|mixed|null> $videoFilesBySlotIndex
     *
     * @return int Rows inserted
     *
     * @throws \App\Exceptions\AffirmationSlotGenerationException
     * @throws \App\Exceptions\ZoomServiceException
     */
    public function saveGeneratedSlots(int $affirmationId, array $slots, array $videoFilesBySlotIndex): int
    {
        return $this->bulkSaveService->saveGeneratedSlots($affirmationId, $slots, $videoFilesBySlotIndex);
    }

    /**
     * @return Builder
     */
    public function getSlotsQuery(): Builder
    {
        return $this->adminService->getSlotsQuery();
    }

    /**
     * Slot with parent affirmation for admin detail view.
     *
     * @param string $uuid
     *
     * @return AffirmationSlot|null
     */
    public function findSlotForAdminView(string $uuid): ?AffirmationSlot
    {
        return $this->adminService->findSlotForAdminView($uuid);
    }

    /**
     * Public URL for a stored video path (S3 temporary URL or local URL).
     *
     * @param string|null $storedPath
     *
     * @return string|null
     */
    public function getVideoPublicUrl(?string $storedPath): ?string
    {
        return $this->videoService->getVideoPublicUrl($storedPath);
    }

    /**
     * DB stores instants in UTC; show wall time in the slot's affirmation timezone.
     *
     * @param Carbon|null $instant
     * @param string|null $timezone
     *
     * @return string
     */
    public function formatSlotInstantForDisplay(?Carbon $instant, ?string $timezone): string
    {
        return $this->adminService->formatSlotInstantForDisplay($instant, $timezone);
    }

    /**
     * @param string $slotUuid
     */
    public function deleteSlotByUuid(string $slotUuid): bool
    {
        return $this->adminService->deleteSlotByUuid($slotUuid);
    }

    /**
     * Same Zoom payload as {@see AdminWorkshopCreationService::createZoomMeetingIfNeeded}; maps API fields to storage.
     *
     * @param array<string, mixed> $input
     *
     * @return array{
     *     join_url: string,
     *     meeting_id: string|null,
     *     host_url: string|null,
     *     password: string|null
     * }
     *
     * @throws \App\Exceptions\ZoomServiceException
     */
    public function generateZoomMeetingResult(array $input): array
    {
        return $this->zoomService->generateZoomMeetingResult($input);
    }

    /**
     * @param array<string, mixed> $input
     *
     * @throws \App\Exceptions\ZoomServiceException
     */
    public function generateZoomJoinUrl(array $input): string
    {
        return $this->zoomService->generateZoomJoinUrl($input);
    }
}
