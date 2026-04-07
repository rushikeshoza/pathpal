<?php

namespace App\Contracts;

use App\DTO\File\FileDeleteDTO;
use App\DTO\File\FileUploadDTO;
use App\DTO\File\MultipleFileUploadDTO;

/**
 * Interface FileUploadInterface
 *
 * This interface defines a method signature for uploading and deleting files.
 *
 * @package App\Contracts
 */
interface FileUploadInterface
{
    /**
     * Upload a file.
     *
     * @param  FileUploadDTO $fileDTO The data transfer object containing information about the file upload.
     * @return string|false The path of the uploaded file or false if the upload fails.
     */
    public function upload(FileUploadDTO $fileDTO): string|false;

    /**
     * Upload multiple files.
     *
     * @param  MultipleFileUploadDTO $fileDTO The data transfer
     *                                    object containing information about the multiple file uploads.
     * @return array An array containing the paths of the uploaded files.
     */
    public function uploadMultiple(MultipleFileUploadDTO $fileDTO): array;

    /**
     * Delete a file.
     *
     * @param  FileDeleteDTO $deleteFileDTO The data transfer object containing information about the file deletion.
     * @return bool The path of the deleted file.
     */
    public function delete(FileDeleteDTO $deleteFileDTO): bool;

    /**
     * Get a temporary URL for a file.
     *
     * @param  string   $storageEngine The storage engine name.
     * @param  string   $filePath      The path of the file.
     * @param  int|null $expiryMinutes  The expiry time in minutes.
     * @return string|null
     */
    public function getTemporaryUrl(string $storageEngine, string $filePath, ?int $expiryMinutes = null): ?string;
}
