<?php

namespace App\Events;

use App\Models\Message;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Message $message,
        public User $user
    ) {}

    /**
     * Broadcast on the chat presence channel for the given room.
     */
    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('chat.' . $this->message->room),
        ];
    }

    /**
     * Data sent to the WebSocket clients.
     */
    public function broadcastWith(): array
    {
        return [
            'id'         => $this->message->id,
            'body'       => $this->message->body,
            'room'       => $this->message->room,
            'user_id'    => $this->user->id,
            'user_name'  => $this->user->name,
            'avatar'     => strtoupper(substr($this->user->name, 0, 1)),
            'created_at' => $this->message->created_at->format('h:i A'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}
