<?php declare(strict_types=1);

// app/Contracts/IPrivateMessageReadRepository.php

namespace App\Contracts;

use Illuminate\Support\Collection;

/**
 * Interface for reading direct-message data.
 */
interface IPrivateMessageReadRepository
{
    /**
     * Fetch the latest conversation slice between two users.
     */
    public function getConversationMessages(int $authId, int $otherId, int $limit = 50): Collection;

    /**
     * Return the unread message ids for one conversation pair.
     */
    public function getUnreadConversationMessageIds(int $senderId, int $receiverId): Collection;

    /**
     * Return only the requested message ids that belong to the conversation pair.
     */
    public function getConversationMessageIdsByIds(int $senderId, int $receiverId, array $messageIds): Collection;

    /**
     * Return outgoing message ids that have been seen after the given cursor.
     */
    public function getSeenConversationMessageIdsAfter(int $senderId, int $receiverId, int $afterId): Collection;

    /**
     * Fetch connected users visible in the DM sidebar, excluding blocked users.
     */
    public function getSidebarUsers(int $authId): Collection;

    /**
     * Get unread counts grouped by sender for the current receiver.
     */
    public function getUnreadCounts(int $receiverId): Collection;

    /**
     * Get the unread message count for one sender/receiver pair.
     */
    public function getUnreadCountForConversation(int $senderId, int $receiverId): int;

    /**
     * Resolve the latest message for each sidebar user.
     */
    public function getLatestMessagesForUsers(int $authId, Collection $userIds): Collection;

    /**
     * Fetch incremental conversation updates after the given message id.
     */
    public function getMessagesAfter(int $authId, int $otherId, int $afterId): Collection;

    /**
     * Fetch older conversation messages that were created before the given message id.
     */
    public function getMessagesBefore(int $authId, int $otherId, int $beforeId, int $limit): Collection;

    /**
     * Fetch paginated connected users visible in the DM sidebar, excluding blocked users.
     * Ordered by the latest message timestamp and connection date.
     */
    public function getPaginatedSidebarUsers(
        int $authId,
        int $perPage = 10,
        int $page = 1,
        ?string $search = null
    ): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
}
