<?php declare(strict_types=1);

namespace App\Services;

/**
 * Shared filesystem configuration helpers (cross-module).
 */
class FilesystemSupport
{
    /**
     * Determine if S3 disk is configured with the required credentials.
     *
     * @return bool
     */
    public function isS3Configured(): bool
    {
        return (bool) (config('filesystems.disks.s3.key')
            && config('filesystems.disks.s3.secret')
            && config('filesystems.disks.s3.region')
            && config('filesystems.disks.s3.bucket'));
    }
}

