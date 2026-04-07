<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DirectMessageSidebarUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly int $conversationUserId,
        public readonly string $preview,
        public readonly string $time,
        public readonly bool $isMine,
        public readonly int $unreadCount,
    ) {
    }

    /**
     * Broadcast sidebar updates on the authenticated user's private sidebar channel.
     */
    public function broadcastOn(): array
    {
        return [new PrivateChannel("dm.sidebar.{$this->userId}")];
    }

    /**
     * Provide a stable event name for sidebar unread/preview updates.
     */
    public function broadcastAs(): string
    {
        return 'dm.sidebar.updated';
    }

    /**
     * Serialize the sidebar preview state for one conversation row.
     */
    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->conversationUserId,
            'preview' => $this->preview,
            'time' => $this->time,
            'is_mine' => $this->isMine,
            'unread_count' => $this->unreadCount,
        ];
    }
}
