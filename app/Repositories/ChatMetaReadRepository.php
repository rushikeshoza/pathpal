<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\PrivateMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Handles unread counts and latest-message metadata for direct messages.
 */
class ChatMetaReadRepository
{
    /**
     * Get unread counts grouped by sender for the current receiver.
     */
    public function getUnreadCounts(int $receiverId): Collection
    {
        return PrivateMessage::query()
            ->where('receiver_id', $receiverId)
            ->whereNull('read_at')
            ->selectRaw('sender_id, count(*) as count')
            ->groupBy('sender_id')
            ->pluck('count', 'sender_id');
    }

    /**
     * Get the unread message count for one sender/receiver pair.
     */
    public function getUnreadCountForConversation(int $senderId, int $receiverId): int
    {
        return PrivateMessage::query()
            ->where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Resolve the latest message for each sidebar user.
     */
    public function getLatestMessagesForUsers(int $authId, Collection $userIds): Collection
    {
        if ($userIds->isEmpty()) {
            return collect();
        }

        $conversationUserExpression = $this->getConversationUserExpression($authId);
        $latestRows = PrivateMessage::query()
            ->selectRaw(
                'MAX(id) as latest_message_id, '
                . $conversationUserExpression
                . ' as conversation_user_id'
            )
            ->where(fn (Builder $query) => $this->applySidebarScope($query, $authId, $userIds))
            ->groupByRaw($conversationUserExpression)
            ->get();

        if ($latestRows->isEmpty()) {
            return collect();
        }

        $messagesById = PrivateMessage::query()
            ->with(['sender', 'receiver'])
            ->whereIn('id', $latestRows->pluck('latest_message_id')->all())
            ->get()
            ->keyBy('id');

        return $latestRows->mapWithKeys(function (object $row) use ($messagesById): array {
            $message = $messagesById->get((int) $row->latest_message_id);

            return $message === null
                ? []
                : [(int) $row->conversation_user_id => $message];
        });
    }

    /**
     * Limit a message query to the users shown in the authenticated sidebar.
     */
    private function applySidebarScope(Builder $query, int $authId, Collection $userIds): void
    {
        $query
            ->where(function (Builder $sidebarQuery) use ($authId, $userIds) {
                $sidebarQuery->where('sender_id', $authId)
                    ->whereIn('receiver_id', $userIds);
            })
            ->orWhere(function (Builder $sidebarQuery) use ($authId, $userIds) {
                $sidebarQuery->where('receiver_id', $authId)
                    ->whereIn('sender_id', $userIds);
            });
    }

    /**
     * Build the SQL expression that resolves the other participant in a conversation.
     */
    private function getConversationUserExpression(int $authId): string
    {
        return "CASE WHEN sender_id = {$authId} THEN receiver_id ELSE sender_id END";
    }
}
