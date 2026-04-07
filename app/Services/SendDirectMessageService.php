<?php

namespace App\Services;

use App\Contracts\IBlockUserService;
use App\DTO\DirectMessages\PrivateMessageData;
use App\DTO\DirectMessages\SendPrivateMessageData;
use App\Events\DirectMessageSidebarUpdated;
use App\Events\PrivateMessageSent;
use App\Events\PrivateMessageStatusUpdated;
use App\Jobs\SendPushNotificationJob;
use App\Contracts\IPrivateMessageReadRepository;
use App\Contracts\IPrivateMessageWriteRepository;
use App\Models\PrivateMessage;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Handles direct-message sending, receipts, push notifications, and sidebar updates.
 */
class SendDirectMessageService
{
    public function __construct(
        private readonly DirectMessageAttachmentService $directMessageAttachmentService,
        private readonly IPrivateMessageReadRepository $readRepository,
        private readonly IPrivateMessageWriteRepository $writeRepository,
        private readonly IBlockUserService $blockUserService,
    ) {
    }

    /**
     * @param User $sender
     * @param SendPrivateMessageData $data
     * @return PrivateMessageData
     */
    public function sendMessage(User $sender, SendPrivateMessageData $data): PrivateMessageData
    {
        $this->assertNotSelfReceiver($sender, $data);
        $this->assertMessagePayload($data);
        $this->assertNotBlocked($sender->id, $data->receiverId);

        $message = $this->writeRepository->createMessage($sender->id, $data);
        $payload = $this->buildMessageData($message, $sender);

        broadcast(new PrivateMessageSent($message, $payload->toArray()))->toOthers();
        $this->broadcastSidebarUpdates($message);
        $this->dispatchPushNotification($sender, $data);

        return $payload;
    }

    /**
     * @param User $authenticatedUser
     * @param int $senderId
     * @return array<int, int>
     */
    public function markSeen(User $authenticatedUser, int $senderId): array
    {
        $messageIds = $this->readRepository
            ->getUnreadConversationMessageIds($senderId, $authenticatedUser->id)
            ->all();

        if ($messageIds === []) {
            return [];
        }

        $this->writeRepository->markConversationAsSeen(
            $senderId,
            $authenticatedUser->id,
        );

        broadcast(
            new PrivateMessageStatusUpdated(
                $senderId,
                $authenticatedUser->id,
                $messageIds,
                'seen',
            )
        );
        $this->broadcastSeenSidebarUpdate($authenticatedUser->id, $senderId);

        return $messageIds;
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
        $conversationMessageIds = $this->readRepository
            ->getConversationMessageIdsByIds(
                $senderId,
                $authenticatedUser->id,
                $messageIds,
            )
            ->all();

        if ($conversationMessageIds === []) {
            return [];
        }

        broadcast(
            new PrivateMessageStatusUpdated(
                $senderId,
                $authenticatedUser->id,
                $conversationMessageIds,
                'delivered',
            )
        );

        return $conversationMessageIds;
    }

    /**
     * @param User $sender
     * @param SendPrivateMessageData $data
     * @return void
     */
    private function assertNotSelfReceiver(User $sender, SendPrivateMessageData $data): void
    {
        abort_if($sender->id === $data->receiverId, 403, 'Cannot DM yourself.');
    }

    /**
     * @param SendPrivateMessageData $data
     * @return void
     */
    private function assertMessagePayload(SendPrivateMessageData $data): void
    {
        if ($data->body === '' && ! $data->hasAttachments()) {
            abort(422, 'Message or attachment required.');
        }
    }

    /**
     * @param  int  $senderId
     * @param  int  $receiverId
     * @return void
     */
    private function assertNotBlocked(int $senderId, int $receiverId): void
    {
        abort_if(
            $this->blockUserService->isBlocked($senderId, $receiverId),
            403,
            'You cannot message this user.',
        );
    }

    /**
     * @param User $sender
     * @param SendPrivateMessageData $data
     * @return void
     */
    private function dispatchPushNotification(User $sender, SendPrivateMessageData $data): void
    {
        SendPushNotificationJob::dispatch($data->receiverId, [
            'title' => $this->resolveSenderName($sender),
            'body' => $this->buildPushBody($data),
            'url' => $this->buildConversationUrl($sender->id),
        ]);
    }

    /**
     * @param int $senderId
     * @return string
     */
    private function buildConversationUrl(int $senderId): string
    {
        $sender = User::query()->find($senderId);
        $conversation = $sender?->uuid ?? (string) $senderId;

        return url('/community/conversations?conversation=' . urlencode($conversation));
    }

    /**
     * @param SendPrivateMessageData $data
     * @return string
     */
    private function buildPushBody(SendPrivateMessageData $data): string
    {
        if (! $data->hasAttachments()) {
            return Str::limit($data->body, 100);
        }

        if ($data->body !== '') {
            return $data->body . ' 📎';
        }

        return '📎 Sent ' . count($data->attachments) . ' file(s)';
    }

    /**
     * @param User $sender
     * @return string
     */
    private function resolveSenderName(User $sender): string
    {
        $fullName = trim(($sender->first_name ?? '') . ' ' . ($sender->last_name ?? ''));

        if ($fullName !== '') {
            return $fullName;
        }

        if (is_string($sender->name) && trim($sender->name) !== '') {
            return trim($sender->name);
        }

        return 'User ' . $sender->id;
    }

    /**
     * @param PrivateMessage $message
     * @param User $sender
     * @return PrivateMessageData
     */
    private function buildMessageData(PrivateMessage $message, User $sender): PrivateMessageData
    {
        return PrivateMessageData::fromModel(
            $message,
            $sender,
            $this->resolveAttachments($message),
        );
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
     * @param PrivateMessage $message
     * @return void
     */
    private function broadcastSidebarUpdates(PrivateMessage $message): void
    {
        $preview = $this->buildSidebarPreview($message);
        $time = (string) $message->created_at?->format('H:i');
        $receiverUnreadCount = $this->readRepository
            ->getUnreadCountForConversation($message->sender_id, $message->receiver_id);

        broadcast(new DirectMessageSidebarUpdated(
            userId: $message->sender_id,
            conversationUserId: $message->receiver_id,
            preview: $preview,
            time: $time,
            isMine: true,
            unreadCount: 0,
        ));

        broadcast(new DirectMessageSidebarUpdated(
            userId: $message->receiver_id,
            conversationUserId: $message->sender_id,
            preview: $preview,
            time: $time,
            isMine: false,
            unreadCount: $receiverUnreadCount,
        ));
    }

    /**
     * @param PrivateMessage $message
     * @return string
     */
    private function buildSidebarPreview(PrivateMessage $message): string
    {
        if (! empty($message->attachments)) {
            return '📎 Attachment';
        }

        return (string) $message->body;
    }

    /**
     * @param int $authenticatedUserId
     * @param int $senderId
     * @return void
     */
    private function broadcastSeenSidebarUpdate(
        int $authenticatedUserId,
        int $senderId,
    ): void {
        broadcast(new DirectMessageSidebarUpdated(
            userId: $authenticatedUserId,
            conversationUserId: $senderId,
            preview: '',
            time: '',
            isMine: false,
            unreadCount: 0,
        ));
    }
}
