<?php
namespace App\Services;

use Aws\S3\S3Client;
use Illuminate\Support\Str;

/**
 * Low-level S3 multipart helper for direct-message image uploads.
 */
class DirectMessageAttachmentS3Service
{
    /**
     * @param int $senderId
     * @param string $fileName
     * @return string
     */
    public function buildObjectKey(int $senderId, string $fileName): string
    {
        return trim((string) config('chat.attachment_path', 'dm-attachments'), '/')
        . '/' . $senderId
        . '/' . Str::uuid()->toString()
        . '-' . $this->sanitizeFileName($fileName);
    }

    /**
     * @return S3Client
     */
    public function makeS3Client(): S3Client
    {
        return new S3Client([
            'version'                 => 'latest',
            'region'                  => (string) config('filesystems.disks.s3.region'),
            'credentials'             => [
                'key'    => (string) config('filesystems.disks.s3.key'),
                'secret' => (string) config('filesystems.disks.s3.secret'),
            ],
            'endpoint'                => config('filesystems.disks.s3.endpoint') ?: null,
            'use_path_style_endpoint' => (bool) config(
                'filesystems.disks.s3.use_path_style_endpoint',
                false,
            ),
        ]);
    }

    /**
     * @param S3Client $client
     * @param string $bucket
     * @param string $key
     * @param string $contentType
     * @return string|null
     */
    public function createMultipartUpload(
        S3Client $client,
        string $bucket,
        string $key,
        string $contentType,
    ): ?string {
        $created = $client->createMultipartUpload([
            'Bucket'      => $bucket,
            'Key'         => $key,
            'ContentType' => $contentType !== '' ? $contentType : 'image/jpeg',
            'ACL'         => 'private',
        ]);

        $uploadId = (string) ($created['UploadId'] ?? '');

        return $uploadId !== '' ? $uploadId : null;
    }

    /**
     * @param S3Client $client
     * @param string $bucket
     * @param string $key
     * @param string $uploadId
     * @param int $partCount
     * @return array<int, array{part_number:int, url:string}>
     */
    public function buildPresignedPartUrls(
        S3Client $client,
        string $bucket,
        string $key,
        string $uploadId,
        int $partCount,
    ): array {
        $signedParts = [];

        for ($partNumber = 1; $partNumber <= $partCount; $partNumber++) {
            $command = $client->getCommand('UploadPart', [
                'Bucket'     => $bucket,
                'Key'        => $key,
                'UploadId'   => $uploadId,
                'PartNumber' => $partNumber,
            ]);

            $presignedRequest = $client->createPresignedRequest(
                $command,
                '+' . (int) config('chat.attachment_presigned_url_ttl_minutes', 20) . ' minutes'
            );

            $signedParts[] = [
                'part_number' => $partNumber,
                'url'         => (string) $presignedRequest->getUri(),
            ];
        }

        return $signedParts;
    }

    /**
     * @param array<int, array<string, mixed>> $parts
     * @return array<int, array{ETag:string, PartNumber:int}>
     */
    public function normalizeCompletedMultipartParts(array $parts): array
    {
        $completedParts = [];

        foreach ($parts as $part) {
            $etag       = trim((string) ($part['etag'] ?? ''));
            $partNumber = (int) ($part['part_number'] ?? 0);

            if ($etag === '' || $partNumber <= 0) {
                continue;
            }

            $completedParts[] = [
                'ETag'       => $etag,
                'PartNumber' => $partNumber,
            ];
        }

        return $completedParts;
    }

    /**
     * @param S3Client $client
     * @param string $bucket
     * @param string $key
     * @param string $uploadId
     * @param array<int, array{ETag:string, PartNumber:int}> $completedParts
     * @return void
     */
    public function completeMultipartUpload(
        S3Client $client,
        string $bucket,
        string $key,
        string $uploadId,
        array $completedParts,
    ): void {
        $client->completeMultipartUpload([
            'Bucket'          => $bucket,
            'Key'             => $key,
            'UploadId'        => $uploadId,
            'MultipartUpload' => [
                'Parts' => $completedParts,
            ],
        ]);
    }

    /**
     * @param string $fileName
     * @return string
     */
    private function sanitizeFileName(string $fileName): string
    {
        $safeName = preg_replace('/[^\p{L}\p{N}._-]/u', '_', $fileName);

        return $safeName !== null && $safeName !== '' ? $safeName : 'image.jpg';
    }
}
