<?php

namespace App\Services;

use App\Contracts\FileUploadInterface;
use App\DTO\File\FileDeleteDTO;
use App\DTO\File\FileUploadDTO;
use App\DTO\File\MultipleFileUploadDTO;
use Illuminate\Support\Facades\Storage;

/**
 * Class FileUploadService
 *
 * Service class responsible for handling file uploads.
 *
 * @package App\Services
 */
class FileUploadService implements FileUploadInterface
{
    /**
     * Upload a single file.
     *
     * @param  FileUploadDTO $fileUploadDTO The DTO containing file upload data.
     * @return string The path of the uploaded file.
     */
    public function upload(FileUploadDTO $fileUploadDTO): string|false
    {
        return $this->diskUpload($fileUploadDTO->fileData, $fileUploadDTO->storageEngine, $fileUploadDTO->filePath);
    }

    /**
     * Upload multiple files.
     *
     * @param  MultipleFileUploadDTO $multiFileUploadDTO The DTO containing multiple file upload data.
     * @return array An array containing the paths of the uploaded files.
     */
    public function uploadMultiple(MultipleFileUploadDTO $multiFileUploadDTO): array
    {
        $files = [];
        foreach ($multiFileUploadDTO->fileData as $fileUploadDTO) {
            $files[] = $this->diskUpload(
                $fileUploadDTO->fileData,
                $fileUploadDTO->storageEngine,
                $fileUploadDTO->filePath
            );
        }
        return $files;
    }

    /**
     * Upload a file to the specified disk.
     *
     * @param  object $fileData      The file data to be uploaded.
     * @param  string $storageEngine The name of the storage engine.
     * @param  string $filePath      The path where the file will be stored.
     * @return string|false The path of the uploaded file.
     */
    public function diskUpload(object $fileData, string $storageEngine, string $filePath): string|false
    {
        return Storage::disk($storageEngine)->putFile($filePath, $fileData);
    }

    /**
     * Delete the file.
     *
     * @param  FileDeleteDTO $deleteFileDTO The FileDeleteDTO object containing file deletion information.
     * @return bool The path of the deleted file.
     */
    public function delete(FileDeleteDTO $deleteFileDTO): bool
    {
        if ($deleteFileDTO->isSoftDelete) {
            return $this->moveFile($deleteFileDTO->storageEngine, $deleteFileDTO->filePath);
        } else {
            return $this->deleteFile($deleteFileDTO->storageEngine, $deleteFileDTO->filePath);
        }
    }

    /**
     * Move a file to trash.
     *
     * @param  string $storageEngine The storage engine where the file is located.
     * @param  string $filePath      The path of the file to move.
     * @return bool True if the file is moved successfully; otherwise, false.
     */
    public function moveFile(string $storageEngine, string $filePath): bool
    {
        return Storage::disk($storageEngine)->move(
            $filePath,
            config('filesystems.default'). '/' . $filePath
        );
    }

    /**
     * Delete a file.
     *
     * @param  string $storageEngine The storage engine where the file is located.
     * @param  string $filePath      The path of the file to delete.
     * @return bool True if the file is deleted successfully; otherwise, false.
     */
    public function deleteFile(string $storageEngine, string $filePath): bool
    {
        return Storage::disk($storageEngine)->delete($filePath);
    }

    /**
     * Get a temporary URL for a file.
     *
     * @param  string   $storageEngine The storage engine name.
     * @param  string   $filePath      The path of the file.
     * @param  int|null $expiryMinutes  The expiry time in minutes.
     * @return string|null
     */
    public function getTemporaryUrl(string $storageEngine, string $filePath, ?int $expiryMinutes = null): ?string
    {
        $expiryMinutes = $expiryMinutes ?? (int) config('filesystems.temporary_url_expiry', 10);
        $disk = Storage::disk($storageEngine);
        if (method_exists($disk, 'temporaryUrl')) {
            return $disk->temporaryUrl($filePath, now()->addMinutes($expiryMinutes));
        }

        return $disk->url($filePath);
    }
}
