<?php

namespace App\DTO\File;

/**
 * Data Transfer Object for multiple file uploads.
 */
class MultipleFileUploadDTO
{
    /**
     * The data of the files to be uploaded.
     *
     * @var array
     */
    public $fileData;

    /**
     * The path where the files will be stored.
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
     * MultipleFileUploadDTO constructor.
     *
     * @param array $fileData The data of the files to be uploaded.
     * @param string|null $storageEngine The storage engine to be used for file storage.
     * @param string|null $filePath The path where the files will be stored.
     */
    public function __construct(
        array $fileData,
        ?string $storageEngine = null,
        ?string $filePath = null
    ) {
        $this->fileData = $fileData;
        $this->storageEngine = $storageEngine ?? config('filesystems.default');
        $this->filePath = $filePath;
    }
}
