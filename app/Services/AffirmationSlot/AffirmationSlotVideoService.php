<?php declare(strict_types=1);

// app/Services/AffirmationSlot/AffirmationSlotVideoService.php

namespace App\Services\AffirmationSlot;

use App\Contracts\IResourceUploadDiskResolver;
use App\DTO\File\FileUploadDTO;
use App\Exceptions\AffirmationSlotGenerationException;
use App\Services\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Video upload + URL resolution for slots.
 */
class AffirmationSlotVideoService
{
    private const AFFIRMATION_SLOT_VIDEO_BASE_PATH = 'affirmation-slots/videos';

    /**
     * @param FileUploadService             $fileUploadService
     * @param IResourceUploadDiskResolver   $resourceUploadDiskResolver
     */
    public function __construct(
        protected FileUploadService $fileUploadService,
        protected IResourceUploadDiskResolver $resourceUploadDiskResolver,
    ) {
    }

    /**
     * @return array{disk: string, path: string}
     *
     * @throws AffirmationSlotGenerationException
     */
    public function uploadPreRecordedVideo(UploadedFile $file, int $affirmationId): array
    {
        $disk = $this->resourceUploadDiskResolver->resolve();
        $path = self::AFFIRMATION_SLOT_VIDEO_BASE_PATH . '/' . $affirmationId;
        $dto = new FileUploadDTO($file, $disk, $path);
        $stored = $this->fileUploadService->upload($dto);

        if ($stored === false || $stored === '') {
            throw new AffirmationSlotGenerationException(trans('affirmationSlot.video_upload_failed'));
        }

        return ['disk' => $disk, 'path' => (string) $stored];
    }

    /**
     * @param string $disk
     * @param string $path
     */
    public function deleteUploadedVideoBestEffort(string $disk, string $path): void
    {
        try {
            $this->fileUploadService->deleteFile($disk, $path);
        } catch (\Throwable $throwable) {
            app('logging')->logErr($throwable);
        }
    }

    /**
     * Public URL for a stored video path (S3 temporary URL or local URL).
     *
     * @param string|null $storedPath
     *
     * @return string|null
     */
    public function getVideoPublicUrl(?string $storedPath): ?string
    {
        if ($storedPath === null || $storedPath === '') {
            return null;
        }

        $url = $storedPath;
        if (! str_starts_with($storedPath, 'http://') && ! str_starts_with($storedPath, 'https://')) {
            $diskName = $this->resourceUploadDiskResolver->resolve();
            /** @var \Illuminate\Filesystem\FilesystemAdapter $diskAdapter */
            $diskAdapter = Storage::disk($diskName);

            if ($diskName === 's3') {
                $expiryMinutes = (int) config('resources.temporary_url_expiry_minutes', 10);
                $url = $diskAdapter->temporaryUrl($storedPath, now()->addMinutes($expiryMinutes));
            } else {
                $url = $diskAdapter->url($storedPath);
            }
        }

        return $url;
    }
}

