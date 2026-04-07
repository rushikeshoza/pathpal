<?php

namespace App\DTO\File;

/**
 * Class FileDeleteDTO
 * Data Transfer Object (DTO) for file deletion.
 */
class FileDeleteDTO
{
    /**
     * The file path to be deleted.
     *
     * @var string
     */
    public $filePath;

    /**
     * Indicates whether the deletion should be soft delete or not.
     *
     * @var bool
     */
    public $isSoftDelete;

    /**
     * The storage engine where the file resides.
     *
     * @var string|null
     */
    public $storageEngine;

    /**
     * FileDeleteDTO constructor.
     *
     * @param string $filePath The file path to be deleted.
     * @param string|null $storageEngine The storage engine where the file resides.
     * @param bool $isSoftDelete Indicates whether the deletion should be soft delete or not.
     */
    public function __construct(
        string $filePath,
        ?string $storageEngine = null,
        ?bool $isSoftDelete = null
    ) {
        $this->filePath = $filePath;
        $this->storageEngine = $storageEngine ?? config('filesystems.default');
        $this->isSoftDelete = $isSoftDelete ?? config('filesystems.soft-delete');
    }
}
