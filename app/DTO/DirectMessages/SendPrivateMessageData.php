<?php

namespace App\DTO\DirectMessages;

/**
 * Immutable payload describing a message being sent through the DM service.
 */
class SendPrivateMessageData
{
    /**
     * Create the outbound private-message payload.
     *
     * @param array<int, array<string, mixed>|mixed> $attachments
     */
    public function __construct(
        public readonly int $receiverId,
        public readonly string $body,
        public readonly array $attachments,
    ) {
    }

    /**
     * Determine whether the outbound message contains any uploaded files.
     */
    public function hasAttachments(): bool
    {
        return $this->attachments !== [];
    }
}
