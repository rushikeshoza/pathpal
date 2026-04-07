<?php declare(strict_types=1);

namespace App\Services;

use Aws\S3\S3Client;
use Illuminate\Support\Str;

/**
 * Multipart upload helper for workshop recording files on S3.
 */
class AdminWorkshopRecordingS3Service
{
    public function __construct(
        private readonly WorkshopAdminSupport $workshopAdminSupport
    ) {
    }

    /**
     * @param object $workshop Workshop entity for UUID path segment.
     * @param string $fileName Original file name.
     */
    public function buildRecordingObjectKey(object $workshop, string $fileName): string
    {
        $basePath = $this->workshopAdminSupport->buildWorkshopPath(
            (string) config('workshop.uploads.recording_path'),
            (string) $workshop->uuid
        );

        return $basePath . '/' . Str::uuid()->toString() . '-' . $this->sanitizeRecordingFileName($fileName);
    }

    /**
     * Build a configured S3 client for multipart uploads.
     */
    public function makeS3Client(): S3Client
    {
        return new S3Client([
            'version' => 'latest',
            'region' => (string) config('filesystems.disks.s3.region'),
            'credentials' => [
                'key' => (string) config('filesystems.disks.s3.key'),
                'secret' => (string) config('filesystems.disks.s3.secret'),
            ],
            'endpoint' => config('filesystems.disks.s3.endpoint') ?: null,
            'use_path_style_endpoint' => (bool) config('filesystems.disks.s3.use_path_style_endpoint', false),
        ]);
    }

    /**
     * @return string|null Upload ID from S3, or null when creation fails.
     */
    public function createS3MultipartUpload(
        S3Client $client,
        string $bucket,
        string $key,
        string $contentType
    ): ?string {
        $created = $client->createMultipartUpload([
            'Bucket' => $bucket,
            'Key' => $key,
            'ContentType' => $contentType !== '' ? $contentType : 'video/mp4',
            'ACL' => 'private',
        ]);

        $uploadId = (string) ($created['UploadId'] ?? '');

        return $uploadId !== '' ? $uploadId : null;
    }

    /**
     * @return array<int, array{part_number: int, url: string}>
     */
    public function buildPresignedPartUrls(
        S3Client $client,
        string $bucket,
        string $key,
        string $uploadId,
        int $partCount
    ): array {
        $signedParts = [];
        for ($partNumber = 1; $partNumber <= $partCount; $partNumber++) {
            $command = $client->getCommand('UploadPart', [
                'Bucket' => $bucket,
                'Key' => $key,
                'UploadId' => $uploadId,
                'PartNumber' => $partNumber,
            ]);
            $presignedRequest = $client->createPresignedRequest($command, '+20 minutes');
            $signedParts[] = [
                'part_number' => $partNumber,
                'url' => (string) $presignedRequest->getUri(),
            ];
        }

        return $signedParts;
    }

    /**
     * @param array<int, array<string, mixed>> $parts Raw parts from the client.
     * @return array<int, array{ETag: string, PartNumber: int}>
     */
    public function normalizeCompletedMultipartParts(array $parts): array
    {
        $completedParts = [];
        foreach ($parts as $part) {
            $etag = (string) ($part['etag'] ?? '');
            $partNumber = (int) ($part['part_number'] ?? 0);
            if ($etag === '' || $partNumber <= 0) {
                continue;
            }
            $completedParts[] = [
                'ETag' => $etag,
                'PartNumber' => $partNumber,
            ];
        }

        return $completedParts;
    }

    /**
     * @param array<int, array{ETag: string, PartNumber: int}> $completedParts Normalized ETag parts.
     */
    public function completeS3MultipartUpload(
        S3Client $client,
        string $bucket,
        string $key,
        string $uploadId,
        array $completedParts
    ): void {
        $client->completeMultipartUpload([
            'Bucket' => $bucket,
            'Key' => $key,
            'UploadId' => $uploadId,
            'MultipartUpload' => [
                'Parts' => $completedParts,
            ],
        ]);
    }

    /**
     * @param string $fileName Original client file name.
     */
    private function sanitizeRecordingFileName(string $fileName): string
    {
        $safeName = preg_replace('/[^\p{L}\p{N}._-]/u', '_', $fileName);

        return ($safeName !== null && $safeName !== '') ? $safeName : 'recording.mp4';
    }
}
