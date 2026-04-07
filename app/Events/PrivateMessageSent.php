<?php

namespace App\Events;

use App\Models\PrivateMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcasts a newly created direct message to both participants in realtime.
 */
class PrivateMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create the realtime event for a persisted private message.
     *
     * @param PrivateMessage $message
     * @param array<string, mixed> $payload
     */
    public function __construct(
        public PrivateMessage $message,
        public array $payload,
    ) {
    }

    /**
     * Resolve the shared private channel used by both users in the conversation.
     *
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        $ids = collect([$this->message->sender_id, $this->message->receiver_id])
            ->sort()
            ->values();

        return [
            new PrivateChannel("dm.{$ids[0]}.{$ids[1]}"),
        ];
    }

    /**
     * Provide a stable frontend event name for realtime DM updates.
     *
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'private.message.sent';
    }

    /**
     * Serialize the private message with normalized attachment metadata.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return $this->payload;
    }
}
