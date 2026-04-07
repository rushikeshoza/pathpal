<?php declare(strict_types=1);

// app/Contracts/IPrivateMessageWriteRepository.php

namespace App\Contracts;

use App\DTO\DirectMessages\SendPrivateMessageData;
use App\Models\PrivateMessage;

/**
 * Interface for writing direct-message data.
 */
interface IPrivateMessageWriteRepository
{
    /**
     * Mark unread messages from one participant to another as seen.
     */
    public function markConversationAsSeen(int $senderId, int $receiverId): void;

    /**
     * Persist a new private message.
     */
    public function createMessage(int $senderId, SendPrivateMessageData $data): PrivateMessage;
}
