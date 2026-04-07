<?php

namespace App\DTO\DirectMessages;

/**
 * Immutable payload for completing a direct-message image upload.
 */
class CompleteDirectMessageAttachmentUploadData
{
    /**
     * Create the image upload completion payload.
     *
     * @param array<int, array<string, mixed>> $parts
     */
    public function __construct(
        public readonly string $uploadId,
        public readonly string $key,
        public readonly array $parts,
        public readonly string $fileName,
        public readonly string $contentType,
        public readonly int $fileSize,
    ) {
    }
}
