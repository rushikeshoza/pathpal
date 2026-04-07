<?php
namespace App\Services;

use App\DTO\DirectMessages\CompleteDirectMessageAttachmentUploadData;
use App\DTO\DirectMessages\DirectMessagePageData;
use App\DTO\DirectMessages\InitiateDirectMessageAttachmentUploadData;
use App\DTO\DirectMessages\PrivateMessageData;
use App\DTO\DirectMessages\SendPrivateMessageData;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Facade service that preserves the DM module API while delegating to focused services.
 */
class DirectMessageService
{
    /**
     * @param DirectMessageConversationService $conversationService
     * @param FetchDirectMessageService $fetchService
     * @param SendDirectMessageService $sendService
     * @param DirectMessageAttachmentHandlerService $attachmentHandlerService
     */
    public function __construct(
        private readonly DirectMessageConversationService $conversationService,
        private readonly FetchDirectMessageService $fetchService,
        private readonly SendDirectMessageService $sendService,
        private readonly DirectMessageAttachmentHandlerService $attachmentHandlerService,
    ) {
    }

    /**
     * @param User $authenticatedUser
     * @return array<string, mixed>
     */
    public function buildInboxViewData(User $authenticatedUser): array
    {
        return $this->conversationService->buildInboxViewData($authenticatedUser);
    }

    /**
     * @param User $authenticatedUser
     * @param User $otherUser
     * @return DirectMessagePageData
     */
    public function buildPageData(User $authenticatedUser, User $otherUser): DirectMessagePageData
    {
        return $this->conversationService->buildPageData($authenticatedUser, $otherUser);
    }

    /**
     * @return int
     */
    public function getMessagePageSize(): int
    {
        return $this->conversationService->getMessagePageSize();
    }

    /**
     * @param User $sender
     * @param SendPrivateMessageData $data
     * @return PrivateMessageData
     */
    public function sendMessage(User $sender, SendPrivateMessageData $data): PrivateMessageData
    {
        return $this->sendService->sendMessage($sender, $data);
    }

    /**
     * @param User $sender
     * @param InitiateDirectMessageAttachmentUploadData $data
     * @return array<string, mixed>|null
     */
    public function initiateAttachmentUpload(
        User $sender,
        InitiateDirectMessageAttachmentUploadData $data,
    ): ?array {
        return $this->attachmentHandlerService->initiateUpload($sender, $data);
    }

    /**
     * @param User $sender
     * @param CompleteDirectMessageAttachmentUploadData $data
     * @return array<string, mixed>|null
     */
    public function completeAttachmentUpload(
        User $sender,
        CompleteDirectMessageAttachmentUploadData $data,
    ): ?array {
        return $this->attachmentHandlerService->completeUpload($sender, $data);
    }

    /**
     * @param User $authenticatedUser
     * @param User $otherUser
     * @param int $afterId
     * @return Collection<int, array<string, mixed>>
     */
    public function getMessagesAfter(
        User $authenticatedUser,
        User $otherUser,
        int $afterId = 0,
    ): Collection {
        return $this->fetchService->getMessagesAfter(
            $authenticatedUser,
            $otherUser,
            $afterId,
        );
    }

    /**
     * @param User $authenticatedUser
     * @param User $otherUser
     * @param int $beforeId
     * @return array{messages: Collection<int, array<string, mixed>>, hasMore: bool}
     */
    public function getMessagesBefore(
        User $authenticatedUser,
        User $otherUser,
        int $beforeId,
    ): array {
        return $this->fetchService->getMessagesBefore(
            $authenticatedUser,
            $otherUser,
            $beforeId,
        );
    }

    /**
     * @param User $authenticatedUser
     * @param User $otherUser
     * @param int $afterId
     * @return array<int, int>
     */
    public function getSeenMessageIdsAfter(
        User $authenticatedUser,
        User $otherUser,
        int $afterId = 0,
    ): array {
        return $this->fetchService->getSeenMessageIdsAfter(
            $authenticatedUser,
            $otherUser,
            $afterId,
        );
    }

    /**
     * @param User $authenticatedUser
     * @param int $senderId
     * @return array<int, int>
     */
    public function markSeen(User $authenticatedUser, int $senderId): array
    {
        return $this->sendService->markSeen($authenticatedUser, $senderId);
    }

    /**
     * @param User $authenticatedUser
     * @param int $senderId
     * @param array<int, int> $messageIds
     * @return array<int, int>
     */
    public function markDelivered(
        User $authenticatedUser,
        int $senderId,
        array $messageIds,
    ): array {
        return $this->sendService->markDelivered(
            $authenticatedUser,
            $senderId,
            $messageIds,
        );
    }

    /**
     * @param User $authenticatedUser
     * @return Collection<int, int>
     */
    public function getUnreadCounts(User $authenticatedUser): Collection
    {
        return $this->conversationService->getUnreadCounts($authenticatedUser);
    }

    /**
     * @param  User  $user
     * @param  int   $perPage
     * @param  int   $page
     * @param  string|null $search
     * @return array
     */
    public function getPaginatedSidebar(User $user, int $perPage, int $page, ?string $search = null): array
    {
        return $this->conversationService->getPaginatedSidebar($user, $perPage, $page, $search);
    }

    /**
     * @return int
     */
    public function getSidebarPageSize(): int
    {
        return $this->conversationService->getSidebarPageSize();
    }

    /**
     * @param User $sender
     * @param User $receiver
     * @return int
     */
    public function getUnreadCountForConversation(User $sender, User $receiver): int
    {
        return $this->conversationService->getUnreadCountForConversation($sender, $receiver);
    }
}
