<?php declare(strict_types=1);

// app/Repositories/PrivateMessageReadRepository.php

namespace App\Repositories;

use App\Contracts\IPrivateMessageReadRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Coordinates direct-message read queries through focused read repositories.
 */
class PrivateMessageReadRepository implements IPrivateMessageReadRepository
{
    public function __construct(
        private readonly ConversationReadRepository $conversationReadRepository,
        private readonly MessageReadRepository $messageReadRepository,
        private readonly ChatMetaReadRepository $chatMetaReadRepository,
    ) {
    }

    public function getConversationMessages(int $authId, int $otherId, int $limit = 50): Collection
    {
        return $this->messageReadRepository->getConversationMessages($authId, $otherId, $limit);
    }

    public function getUnreadConversationMessageIds(int $senderId, int $receiverId): Collection
    {
        return $this->messageReadRepository->getUnreadConversationMessageIds($senderId, $receiverId);
    }

    public function getConversationMessageIdsByIds(
        int $senderId,
        int $receiverId,
        array $messageIds
    ): Collection {
        return $this->messageReadRepository->getConversationMessageIdsByIds(
            $senderId,
            $receiverId,
            $messageIds
        );
    }

    public function getSeenConversationMessageIdsAfter(
        int $senderId,
        int $receiverId,
        int $afterId
    ): Collection {
        return $this->messageReadRepository->getSeenConversationMessageIdsAfter(
            $senderId,
            $receiverId,
            $afterId
        );
    }

    public function getSidebarUsers(int $authId): Collection
    {
        return $this->conversationReadRepository->getSidebarUsers($authId);
    }

    public function getUnreadCounts(int $receiverId): Collection
    {
        return $this->chatMetaReadRepository->getUnreadCounts($receiverId);
    }

    public function getUnreadCountForConversation(int $senderId, int $receiverId): int
    {
        return $this->chatMetaReadRepository->getUnreadCountForConversation($senderId, $receiverId);
    }

    public function getLatestMessagesForUsers(int $authId, Collection $userIds): Collection
    {
        return $this->chatMetaReadRepository->getLatestMessagesForUsers($authId, $userIds);
    }

    public function getMessagesAfter(int $authId, int $otherId, int $afterId): Collection
    {
        return $this->messageReadRepository->getMessagesAfter($authId, $otherId, $afterId);
    }

    public function getMessagesBefore(int $authId, int $otherId, int $beforeId, int $limit): Collection
    {
        return $this->messageReadRepository->getMessagesBefore($authId, $otherId, $beforeId, $limit);
    }

    public function getPaginatedSidebarUsers(
        int $authId,
        int $perPage = 10,
        int $page = 1,
        ?string $search = null
    ): LengthAwarePaginator {
        return $this->conversationReadRepository->getPaginatedSidebarUsers(
            $authId,
            $perPage,
            $page,
            $search
        );
    }
}
