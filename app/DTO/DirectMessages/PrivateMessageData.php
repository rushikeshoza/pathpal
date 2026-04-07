<?php

namespace App\DTO\DirectMessages;

use App\Models\PrivateMessage;
use App\Models\User;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Normalized data-transfer object for one private message payload.
 */
class PrivateMessageData implements Arrayable
{
    /**
     * Create a serializable private-message payload.
     *
     * @param array<int, array<string, mixed>> $attachments
     */
    public function __construct(
        public readonly int $id,
        public readonly string $body,
        public readonly int $senderId,
        public readonly string $senderName,
        public readonly int $receiverId,
        public readonly ?string $createdAt,
        public readonly ?string $createdAtIso,
        public readonly mixed $readAt,
        public readonly array $attachments,
    ) {
    }

    /**
     * Build the DTO from a persisted private message model.
     *
     * @param User|null $sender
     * @param array<int, array<string, mixed>> $attachments
     * @return self
     */
    public static function fromModel(
        PrivateMessage $message,
        ?User $sender = null,
        array $attachments = [],
    ): self {
        $message->loadMissing('sender');
        $resolvedSender = $sender ?? $message->sender;

        return new self(
            id: $message->id,
            body: (string) $message->body,
            senderId: $message->sender_id,
            senderName: (string) ($resolvedSender?->name ?? ''),
            receiverId: $message->receiver_id,
            createdAt: $message->created_at?->format('H:i'),
            createdAtIso: $message->created_at?->toIso8601String(),
            readAt: $message->read_at,
            attachments: $attachments,
        );
    }

    /**
     * Convert the DTO into the array structure used by controllers and broadcasts.
     *
     * @return array{
     *     id: int,
     *     body: string,
     *     sender_id: int,
     *     sender_name: string,
     *     receiver_id: int,
     *     created_at: string|null,
     *     created_at_iso: string|null,
     *     read_at: mixed,
     *     attachments: array<int, array<string, mixed>>
     * }
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'sender_id' => $this->senderId,
            'sender_name' => $this->senderName,
            'receiver_id' => $this->receiverId,
            'created_at' => $this->createdAt,
            'created_at_iso' => $this->createdAtIso,
            'read_at' => $this->readAt,
            'attachments' => $this->attachments,
        ];
    }
}
