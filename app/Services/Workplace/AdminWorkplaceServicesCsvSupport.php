<?php declare(strict_types=1);

// app/Services/Workplace/AdminWorkplaceServicesCsvSupport.php

namespace App\Services\Workplace;

use App\Enums\WorkplaceServiceTypeEnum;
use App\Services\FilesystemSupport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * CSV upload, naming, and cleanup for admin workplace services.
 */
class AdminWorkplaceServicesCsvSupport
{
    private const S3_DISK = 's3';

    /**
     * @param FilesystemSupport $filesystemSupport
     */
    public function __construct(private readonly FilesystemSupport $filesystemSupport)
    {
    }

    /**
     * @param array{id:int,name:string,uuid:string} $workplace
     * @return array{status:string,path:?string}
     */
    public function uploadCsvOrFail(array $workplace, string $serviceUuid, ?UploadedFile $csvFile): array
    {
        $status = $this->filesystemSupport->isS3Configured() ? 'pending' : 's3_not_configured';
        $path = null;

        if ($status === 'pending' && $csvFile === null) {
            $status = 'csv_required';
        }

        if ($status === 'pending' && $csvFile !== null) {
            $dir = $this->buildWorkplaceCsvDir($workplace['uuid'], $serviceUuid);
            $fileName = $this->buildCsvFileName($csvFile->getClientOriginalName());
            $uploaded = Storage::disk(self::S3_DISK)->putFileAs($dir, $csvFile, $fileName, ['visibility' => 'private']);

            if (! is_string($uploaded) || trim($uploaded) === '') {
                $status = 'upload_failed';
            } else {
                $status = 'uploaded';
                $path = $uploaded;
            }
        }

        return ['status' => $status, 'path' => $path];
    }

    /**
     * @param array{id:int,name:string,uuid:string} $workplace
     * @return array{status:string,path:?string}
     */
    public function determineCsvPathForUpdate(
        array $workplace,
        string $serviceUuid,
        ?UploadedFile $csvFile,
        string $serviceType,
        ?string $existingCsvPath
    ): array {
        $newPath = $existingCsvPath;
        $status = 'updated';

        if ($serviceType !== WorkplaceServiceTypeEnum::CSV->value) {
            $newPath = null;
        } else {
            if ($csvFile === null) {
                if ($newPath === null || trim((string) $newPath) === '') {
                    $status = 'csv_required';
                    $newPath = null;
                }
            } else {
                $upload = $this->uploadCsvOrFail($workplace, $serviceUuid, $csvFile);
                if ($upload['status'] !== 'uploaded') {
                    $status = $upload['status'];
                } else {
                    $newPath = $upload['path'];
                }
            }
        }

        return ['status' => $status, 'path' => $newPath];
    }

    /**
     * @param string $workplaceUuid
     * @param string $serviceUuid
     * @return string
     */
    public function buildWorkplaceCsvDir(string $workplaceUuid, string $serviceUuid): string
    {
        return sprintf('workplaces/%s/services/%s/csv', $workplaceUuid, $serviceUuid);
    }

    /**
     * @param string $originalName
     * @return string
     */
    public function buildCsvFileName(string $originalName): string
    {
        $base = pathinfo($originalName, PATHINFO_FILENAME);
        $safeBase = preg_replace('/[^\p{L}\p{N}\-_]+/u', '-', (string) $base) ?: 'services';
        $suffix = (string) now()->format('YmdHis');

        return sprintf('%s-%s.csv', $safeBase, $suffix);
    }

    /**
     * @param string $title
     * @return string
     */
    public function safeCsvDownloadName(string $title): string
    {
        $safe = preg_replace('/[^\p{L}\p{N}\-_]+/u', '-', $title) ?: 'services';

        return sprintf('%s.csv', $safe);
    }

    /**
     * @param string $path
     * @return void
     */
    public function deleteCsvQuietly(string $path): void
    {
        try {
            Storage::disk(self::S3_DISK)->delete($path);
        } catch (\Throwable $e) {
            app('logging')->logErr($e);
        }
    }
}
