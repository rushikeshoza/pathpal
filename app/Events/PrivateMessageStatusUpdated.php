<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PrivateMessageStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $senderId,
        public readonly int $receiverId,
        public readonly array $messageIds,
        public readonly string $status,
    ) {
    }

    /**
     * Broadcast the status update on the shared private conversation channel.
     */
    public function broadcastOn(): array
    {
        $ids = collect([$this->senderId, $this->receiverId])
            ->sort()
            ->values();

        return [
            new PrivateChannel("dm.{$ids[0]}.{$ids[1]}"),
        ];
    }

    /**
     * Provide a stable event name for DM receipt status updates.
     */
    public function broadcastAs(): string
    {
        return 'private.message.status.updated';
    }

    /**
     * Serialize the receipt payload consumed by the DM frontend.
     */
    public function broadcastWith(): array
    {
        return [
            'sender_id' => $this->senderId,
            'receiver_id' => $this->receiverId,
            'message_ids' => $this->messageIds,
            'status' => $this->status,
        ];
    }
}
