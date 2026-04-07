<?php declare(strict_types=1);

namespace App\Services;

use App\DTO\Notification\EmailDTO;
use App\Jobs\SendNotificationJob;
use App\Repositories\WorkshopRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

/**
 * Admin workshop recording uploads (direct and S3 multipart) and related rules.
 */
class AdminWorkshopRecordingService
{
    private ?bool $hasRecordingColumnCache = null;
    private ?string $recordingPathColumnCache = null;
    private Carbon $now;

    public function __construct(
        private readonly WorkshopRepository $workshopRepository,
        private readonly WorkshopAdminSupport $workshopAdminSupport,
        private readonly AdminWorkshopRecordingS3Service $adminWorkshopRecordingS3Service,
    ) {
        $this->now = Carbon::now();
    }

    /**
     * Whether the workshops table has recording metadata columns.
     */
    public function hasRecordingColumn(): bool
    {
        if ($this->hasRecordingColumnCache === null) {
            $this->hasRecordingColumnCache = Schema::hasColumn('workshops', 'recording_uploaded_at')
                && $this->resolveRecordingPathColumn() !== null;
        }
        return $this->hasRecordingColumnCache;
    }

    /**
     * Whether a recording may be uploaded for this workshop.
     */
    public function canUploadRecording(object $workshop): bool
    {
        if (! $this->hasRecordingColumn()) {
            return false;
        }
        $hasEnded = $workshop->end_time !== null && $workshop->end_time->lt($this->now);
        return $workshop->pre_recorded_video_path === null
            && $hasEnded
            && $workshop->recording_uploaded_at === null;
    }

    /**
     * Store a direct (single-request) recording upload.
     */
    public function uploadRecording(int $id, ?UploadedFile $recordingFile = null, ?string $adminEmail = null): bool
    {
        $workshop = $this->workshopRepository->findWithCounts($id);
        if (! $this->isDirectUploadAllowed($workshop, $recordingFile)) {
            return false;
        }
        $recordingPath = $this->workshopAdminSupport->uploadFile(
            $recordingFile,
            $this->workshopAdminSupport->buildWorkshopPath(
                (string) config('workshop.uploads.recording_path'),
                (string) $workshop->uuid
            )
        );

        if ($recordingPath === null || ! $this->persistRecordingMetadata($id, $recordingPath)) {
            return false;
        }
        $this->notifyAdminRecordingUploadedIfNeeded($adminEmail, $workshop);
        return true;
    }

    /**
     * Start S3 multipart upload and return presigned part URLs.
     *
     * @return array<string, mixed>|null
     */
    public function initiateRecordingMultipartUpload(
        int $id,
        string $fileName,
        string $contentType,
        int $fileSizeBytes
    ): ?array {
        $workshop = $this->workshopRepository->findWithCounts($id);
        $bucket = (string) config('filesystems.disks.s3.bucket');
        $partSize = max(1, (int) config('workshop.uploads.recording_multipart_part_size_bytes', 10 * 1024 * 1024));
        $partCount = (int) ceil($fileSizeBytes / $partSize);
        if (
            ! $workshop
            || ! $this->canUploadRecording($workshop)
            || $bucket === ''
            || $partCount < 1
        ) {
            return null;
        }
        $key = $this->adminWorkshopRecordingS3Service->buildRecordingObjectKey($workshop, $fileName);
        $client = $this->adminWorkshopRecordingS3Service->makeS3Client();
        $uploadId = $this->adminWorkshopRecordingS3Service->createS3MultipartUpload(
            $client,
            $bucket,
            $key,
            $contentType
        );
        if ($uploadId === null) {
            return null;
        }
        $signedParts = $this->adminWorkshopRecordingS3Service->buildPresignedPartUrls(
            $client,
            $bucket,
            $key,
            $uploadId,
            $partCount
        );
        return [
            'upload_id' => $uploadId,
            'key' => $key,
            'part_size' => $partSize,
            'parts' => $signedParts,
        ];
    }

    /**
     * Complete multipart upload on S3 and persist recording metadata.
     */
    public function completeRecordingMultipartUpload(
        int $id,
        string $uploadId,
        string $key,
        array $parts,
        ?string $adminEmail
    ): bool {
        $normalizedParts = $this->adminWorkshopRecordingS3Service->normalizeCompletedMultipartParts($parts);
        $workshop = $this->workshopRepository->findWithCounts($id);
        $bucket = (string) config('filesystems.disks.s3.bucket');
        if (
            ! $workshop
            || ! $this->canUploadRecording($workshop)
            || $bucket === ''
            || $normalizedParts === []
        ) {
            return false;
        }
        $client = $this->adminWorkshopRecordingS3Service->makeS3Client();
        $this->adminWorkshopRecordingS3Service->completeS3MultipartUpload(
            $client,
            $bucket,
            $key,
            $uploadId,
            $normalizedParts
        );
        if (! $this->persistRecordingMetadata($id, $key)) {
            return false;
        }
        $this->notifyAdminRecordingUploadedIfNeeded($adminEmail, $workshop);
        return true;
    }
    private function isDirectUploadAllowed(?object $workshop, ?UploadedFile $recordingFile): bool
    {
        return $workshop !== null
            && $recordingFile !== null
            && $this->canUploadRecording($workshop);
    }
    private function persistRecordingMetadata(int $id, string $recordingPathOrKey): bool
    {
        $recordingPathColumn = $this->resolveRecordingPathColumn();
        if ($recordingPathColumn === null) {
            return false;
        }

        return $this->workshopRepository->updateByIdSafe($id, [
            $recordingPathColumn => $recordingPathOrKey,
            'recording_uploaded_at' => $this->workshopAdminSupport->currentUtcTimestamp(),
        ]);
    }

    private function resolveRecordingPathColumn(): ?string
    {
        if ($this->recordingPathColumnCache !== null) {
            return $this->recordingPathColumnCache;
        }

        $recordingPathColumn = null;
        if (Schema::hasColumn('workshops', 'recording_video_path')) {
            $recordingPathColumn = 'recording_video_path';
        } elseif (Schema::hasColumn('workshops', 'pre_recorded_video_path')) {
            $recordingPathColumn = 'pre_recorded_video_path';
        } else {
            $recordingPathColumn = null;
        }

        $this->recordingPathColumnCache = $recordingPathColumn;
        return $this->recordingPathColumnCache;
    }
    private function notifyAdminRecordingUploadedIfNeeded(?string $adminEmail, object $workshop): void
    {
        if ($adminEmail === null || $adminEmail === '') {
            return;
        }
        SendNotificationJob::dispatch(new EmailDTO(
            [$adminEmail],
            trans('workshop.emails.recording_uploaded_subject', ['title' => $workshop->title]),
            trans('workshop.emails.recording_uploaded_body', ['title' => $workshop->title])
        ));
    }
}
