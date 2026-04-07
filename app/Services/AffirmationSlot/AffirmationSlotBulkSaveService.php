<?php declare(strict_types=1);

// app/Services/AffirmationSlot/AffirmationSlotBulkSaveService.php

namespace App\Services\AffirmationSlot;

use App\Exceptions\AffirmationSlotGenerationException;
use App\Exceptions\ZoomServiceException;
use App\Repositories\AffirmationSlotRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Persist generated slots (DB first, then external resources).
 */
class AffirmationSlotBulkSaveService
{
    /**
     * @param AffirmationSlotRepository     $slotRepository
     * @param AffirmationSlotVideoService   $videoService
     * @param AffirmationSlotZoomService    $zoomService
     */
    public function __construct(
        protected AffirmationSlotRepository $slotRepository,
        protected AffirmationSlotVideoService $videoService,
        protected AffirmationSlotZoomService $zoomService,
    ) {
    }

    /**
     * Persist generated slots using a DB-first flow so S3/Zoom are never orphaned by a failed DB commit.
     *
     * @param list<array<string, mixed>>                 $slots
     * @param array<int|string, UploadedFile|mixed|null> $videoFilesBySlotIndex
     *
     * @return int Rows inserted
     *
     * @throws AffirmationSlotGenerationException
     * @throws ZoomServiceException
     */
    public function saveGeneratedSlots(int $affirmationId, array $slots, array $videoFilesBySlotIndex): int
    {
        $this->assertGeneratedSlotsReadyForInsert($slots, $videoFilesBySlotIndex);

        /** @var list<int> $insertedIds */
        $insertedIds = DB::transaction(function () use ($affirmationId, $slots): array {
            $this->slotRepository->deleteByAffirmationId($affirmationId);
            $ids = [];
            foreach ($slots as $slot) {
                $model = $this->slotRepository->create($this->mapGeneratedSlotSkeletonRow($slot));
                $ids[] = (int) $model->id;
            }

            return $ids;
        });

        try {
            $this->hydrateExternalResourcesForInsertedSlots(
                $affirmationId,
                $slots,
                $insertedIds,
                $videoFilesBySlotIndex
            );
        } catch (\Throwable $throwable) {
            $this->slotRepository->deleteByIds($insertedIds);
            throw $throwable;
        }

        return count($insertedIds);
    }

    /**
     * @param list<array<string, mixed>>                 $slots
     * @param array<int|string, UploadedFile|mixed|null> $videoFilesBySlotIndex
     */
    private function assertGeneratedSlotsReadyForInsert(array $slots, array $videoFilesBySlotIndex): void
    {
        foreach ($slots as $i => $slot) {
            $type = (string) ($slot['slot_type'] ?? '');
            if ($type === 'PRE_RECORDED') {
                $file = $videoFilesBySlotIndex[$i] ?? $videoFilesBySlotIndex[(string) $i] ?? null;
                if (! $file instanceof UploadedFile || ! $file->isValid()) {
                    throw new AffirmationSlotGenerationException(trans('affirmationSlot.save_video_required'));
                }

                continue;
            }
            if ($type === 'LIVE') {
                continue;
            }

            throw new AffirmationSlotGenerationException(trans('affirmationSlot.generation_invalid_slot_type'));
        }
    }

    /**
     * @param array<string, mixed> $slot
     *
     * @return array<string, mixed>
     */
    private function mapGeneratedSlotSkeletonRow(array $slot): array
    {
        $type = (string) $slot['slot_type'];
        $tz = $this->trimmedNullableString($slot['timezone'] ?? null) ?? 'UTC';
        $date = trim((string) ($slot['date'] ?? ''));
        $startH = trim((string) ($slot['start_time'] ?? ''));
        $endH = trim((string) ($slot['end_time'] ?? ''));
        $startAt = Carbon::parse($date . ' ' . $startH, $tz);
        $endAt = Carbon::parse($date . ' ' . $endH, $tz);

        return [
            'affirmation_id' => (int) $slot['affirmation_id'],
            'start_time' => $startAt,
            'end_time' => $endAt,
            'duration_minutes' => (int) $slot['duration_minutes'],
            'slot_type' => $type,
            'video_url' => null,
            'live_meeting_url' => null,
            'zoom_meeting_id' => null,
            'zoom_host_url' => null,
            'zoom_password' => null,
            'timezone' => $tz,
            'status' => 'ACTIVE',
        ];
    }

    /**
     * @param mixed $value
     */
    private function trimmedNullableString(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * @param list<array<string, mixed>>                 $slots
     * @param list<int>                                  $insertedIds Same order as $slots
     * @param array<int|string, UploadedFile|mixed|null>  $videoFilesBySlotIndex
     */
    private function hydrateExternalResourcesForInsertedSlots(
        int $affirmationId,
        array $slots,
        array $insertedIds,
        array $videoFilesBySlotIndex
    ): void {
        /** @var list<array{disk: string, path: string}> $storageRollback */
        $storageRollback = [];
        /** @var list<string> $zoomRollback */
        $zoomRollback = [];

        try {
            foreach ($insertedIds as $i => $slotId) {
                $slot = $slots[$i];
                $type = (string) ($slot['slot_type'] ?? '');
                if ($type === 'PRE_RECORDED') {
                    $this->hydratePreRecordedSlot(
                        $affirmationId,
                        $slotId,
                        $videoFilesBySlotIndex,
                        $i,
                        $storageRollback
                    );

                    continue;
                }
                if ($type === 'LIVE') {
                    $this->hydrateLiveSlot($affirmationId, $slotId, $slot, $zoomRollback);
                }
            }
        } catch (\Throwable $throwable) {
            $this->rollbackExternalArtifacts($storageRollback, $zoomRollback);
            throw $throwable;
        }
    }

    /**
     * @param list<array{disk: string, path: string}>     $storageRollback
     * @param array<int|string, UploadedFile|mixed|null>  $videoFilesBySlotIndex
     * @param int|string                                  $i
     */
    private function hydratePreRecordedSlot(
        int $affirmationId,
        int $slotId,
        array $videoFilesBySlotIndex,
        int|string $i,
        array &$storageRollback
    ): void {
        $file = $videoFilesBySlotIndex[$i] ?? $videoFilesBySlotIndex[(string) $i] ?? null;
        if (! $file instanceof UploadedFile || ! $file->isValid()) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.save_video_required'));
        }

        $uploaded = $this->videoService->uploadPreRecordedVideo($file, $affirmationId);
        $storageRollback[] = ['disk' => $uploaded['disk'], 'path' => $uploaded['path']];

        $ok = $this->slotRepository->update($slotId, [
            'video_url' => $uploaded['path'],
            'live_meeting_url' => null,
            'zoom_meeting_id' => null,
            'zoom_host_url' => null,
            'zoom_password' => null,
        ]);
        if (! $ok) {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.video_upload_failed'));
        }
    }

    /**
     * @param list<string> $zoomRollback
     * @param array<string, mixed> $slot
     */
    private function hydrateLiveSlot(int $affirmationId, int $slotId, array $slot, array &$zoomRollback): void
    {
        $zoom = $this->zoomService->generateZoomMeetingResult($this->buildZoomInputForSlot($slot, $affirmationId));
        $meetingId = $zoom['meeting_id'];
        if ($meetingId !== null && $meetingId !== '') {
            $zoomRollback[] = $meetingId;
        }

        $ok = $this->slotRepository->update($slotId, [
            'live_meeting_url' => $zoom['join_url'],
            'video_url' => null,
            'zoom_meeting_id' => $meetingId,
            'zoom_host_url' => $zoom['host_url'],
            'zoom_password' => $zoom['password'],
        ]);
        if (! $ok) {
            throw new AffirmationSlotGenerationException(trans('common.something_wrong'));
        }
    }

    /**
     * @param array<string, mixed> $slot
     *
     * @return array<string, mixed>
     */
    private function buildZoomInputForSlot(array $slot, int $affirmationId): array
    {
        return [
            'affirmation_id' => $affirmationId,
            'date' => $slot['date'] ?? null,
            'start_time' => $slot['start_time'] ?? null,
            'end_time' => $slot['end_time'] ?? null,
            'duration_minutes' => $slot['duration_minutes'] ?? null,
            'timezone' => $slot['timezone'] ?? null,
        ];
    }

    /**
     * @param list<array{disk: string, path: string}> $storageRollback
     * @param list<string>                            $zoomRollback
     */
    private function rollbackExternalArtifacts(array $storageRollback, array $zoomRollback): void
    {
        foreach ($storageRollback as $item) {
            $this->videoService->deleteUploadedVideoBestEffort($item['disk'], $item['path']);
        }

        foreach ($zoomRollback as $meetingId) {
            $this->zoomService->deleteMeetingBestEffort($meetingId);
        }
    }
}

