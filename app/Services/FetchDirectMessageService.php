<?php

namespace App\Services;

use App\DTO\DirectMessages\PrivateMessageData;
use App\Models\PrivateMessage;
use App\Models\User;
use App\Contracts\IPrivateMessageReadRepository;
use Illuminate\Support\Collection;

/**
 * Reads conversation history, latest messages, and seen status updates.
 */
class FetchDirectMessageService
{
    /**
     * Number of direct messages loaded per history page.
     */
    private const MESSAGE_PAGE_SIZE = 15;

    public function __construct(
        private readonly DirectMessageAttachmentService $directMessageAttachmentService,
        private readonly IPrivateMessageReadRepository $privateMessageReadRepository,
    ) {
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
        $this->assertNotSelfConversation($authenticatedUser, $otherUser);

        return $this->privateMessageReadRepository
            ->getMessagesAfter($authenticatedUser->id, $otherUser->id, $afterId)
            ->map(fn (PrivateMessage $message) => $this->serializeMessage($message))
            ->values();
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
        $this->assertNotSelfConversation($authenticatedUser, $otherUser);

        $messages = $this->privateMessageReadRepository->getMessagesBefore(
            $authenticatedUser->id,
            $otherUser->id,
            $beforeId,
            self::MESSAGE_PAGE_SIZE + 1,
        );
        $hasMore = $messages->count() > self::MESSAGE_PAGE_SIZE;
        $visibleMessages = $messages
            ->take(self::MESSAGE_PAGE_SIZE)
            ->reverse()
            ->values()
            ->map(fn (PrivateMessage $message) => $this->serializeMessage($message))
            ->values();

        return [
            'messages' => $visibleMessages,
            'hasMore' => $hasMore,
        ];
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
        $this->assertNotSelfConversation($authenticatedUser, $otherUser);

        return $this->privateMessageReadRepository
            ->getSeenConversationMessageIdsAfter(
                $authenticatedUser->id,
                $otherUser->id,
                $afterId,
            )
            ->all();
    }

    /**
     * @param PrivateMessage $message
     * @return array<string, mixed>
     */
    private function serializeMessage(PrivateMessage $message): array
    {
        return PrivateMessageData::fromModel(
            $message,
            $message->sender,
            $this->resolveAttachments($message),
        )->toArray();
    }

    /**
     * @param PrivateMessage $message
     * @return array<int, array<string, mixed>>
     */
    private function resolveAttachments(PrivateMessage $message): array
    {
        return collect($message->attachments ?? [])
            ->map(fn (array $attachment) => $this->resolveAttachment($attachment))
            ->values()
            ->all();
    }

    /**
     * @param array<string, mixed> $attachment
     * @return array<string, mixed>
     */
    private function resolveAttachment(array $attachment): array
    {
        $mime = $attachment['mime'] ?? null;

        return array_merge($attachment, [
            'is_image' => (bool) (
                $attachment['is_image']
                ?? (is_string($mime) && str_starts_with($mime, 'image/'))
            ),
            'url' => $this->directMessageAttachmentService->buildTemporaryUrl($attachment),
        ]);
    }

    /**
     * @param User $authenticatedUser
     * @param User $otherUser
     * @return void
     */
    private function assertNotSelfConversation(
        User $authenticatedUser,
        User $otherUser,
    ): void {
        abort_if(
            $authenticatedUser->id === $otherUser->id,
            403,
            'Cannot DM yourself.',
        );
    }
}
