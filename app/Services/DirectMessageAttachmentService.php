<?php
namespace App\Services;

use App\DTO\DirectMessages\CompleteDirectMessageAttachmentUploadData;
use App\DTO\DirectMessages\InitiateDirectMessageAttachmentUploadData;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

/**
 * Orchestrates chunked S3 uploads and presigned URL generation for direct-message images.
 */
class DirectMessageAttachmentService
{
    /**
     * @param DirectMessageAttachmentS3Service $directMessageAttachmentS3Service
     */
    public function __construct(
        private readonly DirectMessageAttachmentS3Service $directMessageAttachmentS3Service,
    ) {
    }

    /**
     * @param User $sender
     * @param InitiateDirectMessageAttachmentUploadData $data
     * @return array<string, mixed>|null
     */
    public function initiateUpload(
        User $sender,
        InitiateDirectMessageAttachmentUploadData $data,
    ): ?array {
        if (! $this->canInitiateUpload($data)) {
            return null;
        }

        $bucket = $this->resolveBucket();

        if ($bucket === null) {
            return null;
        }

        return $this->createMultipartUploadPayload($sender, $data, $bucket);
    }

    /**
     * @param User $sender
     * @param CompleteDirectMessageAttachmentUploadData $data
     * @return array<string, mixed>|null
     */
    public function completeUpload(
        User $sender,
        CompleteDirectMessageAttachmentUploadData $data,
    ): ?array {
        if (! $this->canCompleteUpload($sender, $data)) {
            return null;
        }

        $bucket         = $this->resolveBucket();
        $completedParts = $this->directMessageAttachmentS3Service
            ->normalizeCompletedMultipartParts($data->parts);

        if ($bucket === null || $completedParts === []) {
            return null;
        }

        return $this->finalizeMultipartUpload($data, $bucket, $completedParts);
    }

    /**
     * @param InitiateDirectMessageAttachmentUploadData $data
     * @return bool
     */
    private function canInitiateUpload(InitiateDirectMessageAttachmentUploadData $data): bool
    {
        return $this->isUploadAllowed($data->contentType, $data->fileSize);
    }

    /**
     * @param User $sender
     * @param CompleteDirectMessageAttachmentUploadData $data
     * @return bool
     */
    private function canCompleteUpload(
        User $sender,
        CompleteDirectMessageAttachmentUploadData $data,
    ): bool {
        return $this->isUploadAllowed($data->contentType, $data->fileSize)
        && $this->belongsToSender($sender, $data->key);
    }

    /**
     * @return string|null
     */
    private function resolveBucket(): ?string
    {
        $bucket = (string) config('filesystems.disks.s3.bucket');

        return $bucket !== '' ? $bucket : null;
    }

    /**
     * @param User $sender
     * @param InitiateDirectMessageAttachmentUploadData $data
     * @param string $bucket
     * @return array<string, mixed>|null
     */
    private function createMultipartUploadPayload(
        User $sender,
        InitiateDirectMessageAttachmentUploadData $data,
        string $bucket,
    ): ?array {
        $key = $this->directMessageAttachmentS3Service
            ->buildObjectKey($sender->id, $data->fileName);
        $client   = $this->directMessageAttachmentS3Service->makeS3Client();
        $uploadId = $this->directMessageAttachmentS3Service->createMultipartUpload(
            $client,
            $bucket,
            $key,
            $data->contentType,
        );

        if ($uploadId === null) {
            return null;
        }

        $partSize  = $this->resolvePartSize();
        $partCount = max(1, (int) ceil($data->fileSize / $partSize));

        return [
            'upload_id' => $uploadId,
            'key'       => $key,
            'part_size' => $partSize,
            'parts'     => $this->directMessageAttachmentS3Service->buildPresignedPartUrls(
                $client,
                $bucket,
                $key,
                $uploadId,
                $partCount,
            ),
        ];
    }

    /**
     * @param CompleteDirectMessageAttachmentUploadData $data
     * @param string $bucket
     * @param array<int, array{ETag:string, PartNumber:int}> $completedParts
     * @return array<string, mixed>
     */
    private function finalizeMultipartUpload(
        CompleteDirectMessageAttachmentUploadData $data,
        string $bucket,
        array $completedParts,
    ): array {
        $client = $this->directMessageAttachmentS3Service->makeS3Client();
        $this->directMessageAttachmentS3Service->completeMultipartUpload(
            $client,
            $bucket,
            $data->key,
            $data->uploadId,
            $completedParts,
        );

        $attachment = [
            'disk'     => $this->getAttachmentDisk(),
            'path'     => $data->key,
            'name'     => $data->fileName,
            'size'     => $data->fileSize,
            'mime'     => $data->contentType,
            'is_image' => true,
        ];

        return [
            'attachment' => array_merge(
                $attachment,
                ['url' => $this->buildTemporaryUrl($attachment)],
            ),
        ];
    }

    /**
     * @return int
     */
    private function resolvePartSize(): int
    {
        return max(
            5 * 1024 * 1024,
            (int) config('chat.multipart_part_size_bytes', 5 * 1024 * 1024),
        );
    }

    /**
     * @param array<string, mixed> $attachment
     * @return string
     */
    public function buildTemporaryUrl(array $attachment): string
    {
        $diskName    = (string) ($attachment['disk'] ?? $this->getAttachmentDisk());
        $path        = trim((string) ($attachment['path'] ?? ''));
        $existingUrl = trim((string) ($attachment['url'] ?? ''));

        if ($path === '') {
            return $existingUrl;
        }

        $disk      = Storage::disk($diskName);
        $expiresAt = now()->addMinutes((int) config('chat.attachment_presigned_url_ttl_minutes', 20));

        if (method_exists($disk, 'temporaryUrl')) {
            return $disk->temporaryUrl($path, $expiresAt);
        }

        return method_exists($disk, 'url') ? $disk->url($path) : $existingUrl;
    }

    /**
     * @param string $contentType
     * @param int $fileSize
     * @return bool
     */
    private function isUploadAllowed(string $contentType, int $fileSize): bool
    {
        return str_starts_with($contentType, 'image/')
        && $fileSize > 0
            && $fileSize <= ((int) config('chat.max_file_size_mb', 5) * 1024 * 1024);
    }

    /**
     * @param User $sender
     * @param string $key
     * @return bool
     */
    private function belongsToSender(User $sender, string $key): bool
    {
        $prefix = trim((string) config('chat.attachment_path', 'dm-attachments'), '/') . '/' . $sender->id . '/';

        return str_starts_with($key, $prefix);
    }

    /**
     * @return string
     */
    private function getAttachmentDisk(): string
    {
        return (string) config('chat.attachment_disk', 's3');
    }
}
