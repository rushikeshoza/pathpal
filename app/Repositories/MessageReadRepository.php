<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\PrivateMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Handles read queries for direct-message histories and message ids.
 */
class MessageReadRepository
{
    /**
     * Fetch the latest conversation slice between two users.
     */
    public function getConversationMessages(int $authId, int $otherId, int $limit = 50): Collection
    {
        return $this->newConversationQuery($authId, $otherId)
            ->with(['sender', 'receiver'])
            ->latest('id')
            ->take($limit)
            ->get()
            ->reverse()
            ->values();
    }

    /**
     * Return the unread message ids for one conversation pair.
     */
    public function getUnreadConversationMessageIds(int $senderId, int $receiverId): Collection
    {
        return PrivateMessage::query()
            ->where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->whereNull('read_at')
            ->orderBy('id')
            ->pluck('id');
    }

    /**
     * Return only the requested message ids that belong to the conversation pair.
     */
    public function getConversationMessageIdsByIds(
        int $senderId,
        int $receiverId,
        array $messageIds
    ): Collection {
        if ($messageIds === []) {
            return collect();
        }

        return PrivateMessage::query()
            ->where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->whereIn('id', $messageIds)
            ->orderBy('id')
            ->pluck('id');
    }

    /**
     * Return outgoing message ids that have been seen after the given cursor.
     */
    public function getSeenConversationMessageIdsAfter(
        int $senderId,
        int $receiverId,
        int $afterId
    ): Collection {
        return PrivateMessage::query()
            ->where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->whereNotNull('read_at')
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->pluck('id');
    }

    /**
     * Fetch incremental conversation updates after the given message id.
     */
    public function getMessagesAfter(int $authId, int $otherId, int $afterId): Collection
    {
        return $this->newConversationQuery($authId, $otherId)
            ->with('sender')
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();
    }

    /**
     * Fetch older conversation messages created before the given message id.
     */
    public function getMessagesBefore(
        int $authId,
        int $otherId,
        int $beforeId,
        int $limit
    ): Collection {
        return $this->newConversationQuery($authId, $otherId)
            ->with('sender')
            ->where('id', '<', $beforeId)
            ->latest('id')
            ->take($limit)
            ->get();
    }

    /**
     * Create the base query for one two-user conversation.
     */
    private function newConversationQuery(int $authId, int $otherId): Builder
    {
        return PrivateMessage::query()
            ->where(fn (Builder $query) => $this->applyConversationScope($query, $authId, $otherId));
    }

    /**
     * Limit a query to messages exchanged by the two provided users.
     */
    private function applyConversationScope(Builder $query, int $authId, int $otherId): void
    {
        $query
            ->where(function (Builder $conversationQuery) use ($authId, $otherId) {
                $conversationQuery->where('sender_id', $authId)
                    ->where('receiver_id', $otherId);
            })
            ->orWhere(function (Builder $conversationQuery) use ($authId, $otherId) {
                $conversationQuery->where('sender_id', $otherId)
                    ->where('receiver_id', $authId);
            });
    }
}
