<?php declare(strict_types=1);

namespace App\Services;

use App\DTO\File\FileUploadDTO;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Shared upload path, disk resolution, and datetime formatting for admin workshop flows.
 */
class WorkshopAdminSupport
{
    private const UTC_TIMEZONE_CONFIG = 'app.defaults.utc_timezone';

    private const DB_DATETIME_FORMAT_CONFIG = 'app.defaults.db_datetime_format';

    private ?string $cachedDbDatetimeFormat = null;

    private ?string $cachedLocalDatetimeFormat = null;

    public function __construct(
        private readonly FileUploadService $fileUploadService,
        private readonly FilesystemSupport $filesystemSupport
    ) {
    }

    /**
     * Upload a file and return the stored path when available.
     */
    public function uploadFile(?UploadedFile $file, string $path): ?string
    {
        if (! $file) {
            return null;
        }

        $disk = $this->resolveUploadDisk();
        $uploadDTO = new FileUploadDTO($file, $disk, $path);
        $storedPath = $this->fileUploadService->upload($uploadDTO);

        return $storedPath === false ? null : $storedPath;
    }

    /**
     * Build a workshop upload path segment (base + workshop UUID).
     */
    public function buildWorkshopPath(string $basePath, string $workshopUuid): string
    {
        $basePath = trim($basePath, '/');

        return $basePath . '/' . $workshopUuid;
    }

    /**
     * Resolve the upload disk based on configuration and S3 availability.
     */
    public function resolveUploadDisk(): string
    {
        $preferredDisk = (string) config('workshop.uploads.disk', config('filesystems.default'));

        if ($preferredDisk !== 's3') {
            return $preferredDisk;
        }

        if ($this->filesystemSupport->isS3Configured()) {
            return 's3';
        }

        return (string) config('workshop.uploads.fallback_disk', config('filesystems.default'));
    }

    /**
     * Current UTC timestamp formatted for DB storage.
     */
    public function currentUtcTimestamp(): string
    {
        $utcTimezone = (string) config(self::UTC_TIMEZONE_CONFIG, 'UTC');

        return Carbon::now($utcTimezone)->format($this->getDbDatetimeFormat());
    }

    /**
     * DB datetime format from config with workshop fallback.
     */
    public function getDbDatetimeFormat(): string
    {
        if ($this->cachedDbDatetimeFormat === null) {
            $configured = (string) config(self::DB_DATETIME_FORMAT_CONFIG, '');
            $fallback = (string) config('workshop.datetime.db_format_fallback', 'Y-m-d H:i:s');

            $this->cachedDbDatetimeFormat = $configured !== '' ? $configured : $fallback;
        }

        return $this->cachedDbDatetimeFormat;
    }

    /**
     * Local datetime format for workshop create/update forms.
     */
    public function getLocalDatetimeFormat(): string
    {
        if ($this->cachedLocalDatetimeFormat === null) {
            $this->cachedLocalDatetimeFormat = (string) config('workshop.datetime.local_format', 'Y-m-d H:i');
        }

        return $this->cachedLocalDatetimeFormat;
    }

    /**
     * Build a public URL (or temporary URL for S3) for a stored path.
     *
     * @param string|null $path Stored object path.
     * @param int $temporaryUrlMinutes TTL for S3 temporary URLs.
     * @return string|null URL or null when path empty.
     */
    public function getStoredFileUrl(?string $path, int $temporaryUrlMinutes = 10): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $diskName = $this->resolveUploadDisk();
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk($diskName);

        if ($diskName === 's3' && is_callable([$disk, 'temporaryUrl'])) {
            $expiry = Carbon::now()->addMinutes($temporaryUrlMinutes);
            return (string) call_user_func([$disk, 'temporaryUrl'], $path, $expiry);
        }

        return (string) call_user_func([$disk, 'url'], $path);
    }

    // S3 config check moved to FilesystemSupport for reuse.
}
