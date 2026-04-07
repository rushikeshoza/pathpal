<?php
namespace App\Services;

use App\DTO\DirectMessages\CompleteDirectMessageAttachmentUploadData;
use App\DTO\DirectMessages\InitiateDirectMessageAttachmentUploadData;
use App\Models\User;

/**
 * Coordinates direct-message attachment upload requests for the controller layer.
 */
class DirectMessageAttachmentHandlerService
{
    /**
     * @param DirectMessageAttachmentService $directMessageAttachmentService
     */
    public function __construct(
        private readonly DirectMessageAttachmentService $directMessageAttachmentService,
    ) {
    }

    /**
     * @param User $sender
     * @param InitiateDirectMessageAttachmentUploadData $data
     * @return array<string, mixed>|null
     */
    public function initiateUpload(
        User $sender,
        InitiateDirectMessageAttachmentUploadData $data,
    ): ?array {
        return $this->directMessageAttachmentService->initiateUpload($sender, $data);
    }

    /**
     * @param User $sender
     * @param CompleteDirectMessageAttachmentUploadData $data
     * @return array<string, mixed>|null
     */
    public function completeUpload(
        User $sender,
        CompleteDirectMessageAttachmentUploadData $data,
    ): ?array {
        return $this->directMessageAttachmentService->completeUpload($sender, $data);
    }
}
