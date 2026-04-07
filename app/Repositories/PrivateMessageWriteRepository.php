<?php declare(strict_types=1);

// app/Repositories/PrivateMessageWriteRepository.php

namespace App\Repositories;

use App\Contracts\IPrivateMessageWriteRepository;
use App\DTO\DirectMessages\SendPrivateMessageData;
use App\Models\PrivateMessage;

/**
 * Encapsulates all write operations for the direct-message feature.
 */
class PrivateMessageWriteRepository implements IPrivateMessageWriteRepository
{
    /**
     * Mark unread messages from one participant to another as seen.
     */
    public function markConversationAsSeen(int $senderId, int $receiverId): void
    {
        PrivateMessage::where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Persist a new private message.
     */
    public function createMessage(int $senderId, SendPrivateMessageData $data): PrivateMessage
    {
        return PrivateMessage::create([
            'sender_id' => $senderId,
            'receiver_id' => $data->receiverId,
            'body' => $data->body,
            'attachments' => $data->hasAttachments() ? $data->attachments : null,
        ]);
    }
}
