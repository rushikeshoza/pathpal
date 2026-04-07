<?php declare(strict_types=1);

// app/Services/Workplace/WorkplaceServicesCsvLinkSupport.php

namespace App\Services\Workplace;

use App\Services\FilesystemSupport;
use Illuminate\Support\Facades\Storage;

class WorkplaceServicesCsvLinkSupport
{
    private const S3_DISK = 's3';

    /**
     * @param FilesystemSupport $filesystemSupport
     */
    public function __construct(private readonly FilesystemSupport $filesystemSupport)
    {
    }

    /**
     * Build a presigned S3 URL for a private CSV object.
     *
     * @param string $path
     * @param string $downloadName
     * @return string|null
     */
    public function buildPresignedUrl(string $path, string $downloadName): ?string
    {
        $url = null;
        $cleanPath = trim($path);

        if ($cleanPath === '' || !$this->filesystemSupport->isS3Configured()) {
            return $url;
        }

        try {
            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk(self::S3_DISK);

            if ($disk->exists($cleanPath)) {
                $disposition = sprintf('attachment; filename="%s"', addcslashes($downloadName, '"\\'));
                /** @var string $temp */
                $temp = $disk->temporaryUrl($cleanPath, now()->addMinutes(10), [
                    'ResponseContentDisposition' => $disposition,
                ]);
                $url = trim($temp) !== '' ? $temp : null;
            }
        } catch (\Throwable $e) {
            app('logging')->logErr($e);
        }

        return $url;
    }
}

