<?php

namespace App\DTO\File;

/**
 * Data Transfer Object for file uploads.
 */
class FileUploadDTO
{
    /**
     * The data of the file to be uploaded.
     *
     * @var object
     */
    public $fileData;

    /**
     * The path where the file will be stored.
     *
     * @var string|null
     */
    public $filePath;

    /**
     * The storage engine to be used for file storage.
     *
     * @var string|null
     */
    public $storageEngine;

    /**
     * FileUploadDTO constructor.
     *
     * @param object $fileData The data of the file to be uploaded.
     * @param string|null $storageEngine The storage engine to be used for file storage.
     * @param string|null $filePath The path where the file will be stored.
     */
    public function __construct(
        object $fileData,
        ?string $storageEngine = null,
        ?string $filePath = null
    ) {
        $this->fileData = $fileData;
        $this->storageEngine = $storageEngine ?? config('filesystems.default');
        $this->filePath = $filePath;
    }
}
