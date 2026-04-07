<?php declare(strict_types=1);

// app/Services/ResourceUploadDiskResolver.php

namespace App\Services;

use App\Contracts\IResourceUploadDiskResolver;

/**
 * Same disk resolution for affirmations, affirmation slot videos, and other resource uploads.
 */
class ResourceUploadDiskResolver implements IResourceUploadDiskResolver
{
    /**
     * @return string
     */
    public function resolve(): string
    {
        $preferredDisk = (string) config('resources.uploads.disk', config('filesystems.default'));

        if ($preferredDisk !== 's3') {
            return $preferredDisk;
        }

        if ($this->isS3Configured()) {
            return 's3';
        }

        return (string) config('resources.uploads.fallback_disk', config('filesystems.default'));
    }

    /**
     * @return bool
     */
    private function isS3Configured(): bool
    {
        if (! class_exists('League\\Flysystem\\AwsS3V3\\PortableVisibilityConverter')) {
            return false;
        }

        $disk = config('filesystems.disks.s3');
        if (! is_array($disk)) {
            return false;
        }

        $requiredKeys = ['key', 'secret', 'region', 'bucket'];
        $missingKey = collect($requiredKeys)->first(fn (string $key): bool => empty($disk[$key]));

        return $missingKey === null;
    }
}
