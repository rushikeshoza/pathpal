<?php declare(strict_types=1);
// app/Traits/HasPresignedUrls.php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

/**
 * Trait HasPresignedUrls
 *
 * Provides utility methods to generate presigned URLs for S3 storage.
 */
trait HasPresignedUrls
{
    /**
     * Get a browser-ready URL for a stored file path.
     *
     * @param string|null $storedPath The relative path or absolute URL.
     * @return string|null
     */
    public function getPresignedUrl(?string $storedPath): ?string
    {
        $presignedUrl = null;

        if ($storedPath !== null && $storedPath !== '') {
            if (str_starts_with($storedPath, 'http://') || str_starts_with($storedPath, 'https://')) {
                $presignedUrl = $storedPath;
            } else {
                $diskName = $this->resolveUploadDisk();
                /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
                $disk = Storage::disk($diskName);

                if ($diskName === 's3') {
                    $expiryMinutes = (int)config('resources.temporary_url_expiry_minutes', 10);
                    $presignedUrl = $disk->temporaryUrl($storedPath, now()->addMinutes($expiryMinutes));
                } else {
                    $presignedUrl = $disk->url($storedPath);
                }
            }
        }

        return $presignedUrl;
    }

    /**
     * Resolve the configured upload disk (prefer S3, fallback to local).
     *
     * @return string
     */
    protected function resolveUploadDisk(): string
    {
        $preferredDisk = (string)config('resources.uploads.disk', config('filesystems.default'));

        if ($preferredDisk !== 's3') {
            return $preferredDisk;
        }

        if ($this->isS3Configured()) {
            return 's3';
        }

        return (string)config('resources.uploads.fallback_disk', config('filesystems.default'));
    }

    /**
     * Check if S3 is correctly configured in filesystems.php.
     *
     * @return bool
     */
    protected function isS3Configured(): bool
    {
        return class_exists('League\\Flysystem\\AwsS3V3\\PortableVisibilityConverter')
            && $this->hasS3Credentials();
    }

    /**
     * Check whether all required S3 credentials are present.
     *
     * @return bool
     */
    protected function hasS3Credentials(): bool
    {
        return (bool) (
            config('filesystems.disks.s3.key')
            && config('filesystems.disks.s3.secret')
            && config('filesystems.disks.s3.region')
            && config('filesystems.disks.s3.bucket')
        );
    }
}
