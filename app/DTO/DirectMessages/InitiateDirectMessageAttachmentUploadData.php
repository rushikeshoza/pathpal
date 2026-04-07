<?php

namespace App\DTO\DirectMessages;

/**
 * Immutable payload for starting a direct-message image upload.
 */
class InitiateDirectMessageAttachmentUploadData
{
    /**
     * Create the image upload initiation payload.
     *
     * @param string $fileName
     * @param string $contentType
     * @param int $fileSize
     */
    public function __construct(
        public readonly string $fileName,
        public readonly string $contentType,
        public readonly int $fileSize,
    ) {
    }
}
