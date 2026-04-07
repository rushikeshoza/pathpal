<?php
namespace App\Services;

use App\Contracts\IUserPhotoPresignedUrlService;
use App\Contracts\IPrivateMessageReadRepository;
use App\Contracts\IPrivateMessageWriteRepository;
use App\DTO\DirectMessages\DirectMessagePageData;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Builds direct-message page data and sidebar state.
 */
class DirectMessageConversationService
{
    private const MESSAGE_PAGE_SIZE = 15;
    private const SIDEBAR_PAGE_SIZE = 8;

    /**
     * @param IPrivateMessageReadRepository $readRepository
     * @param IPrivateMessageWriteRepository $writeRepository
     * @param IUserPhotoPresignedUrlService $photoPresignedUrlService
     */
    public function __construct(
        private readonly IPrivateMessageReadRepository $readRepository,
        private readonly IPrivateMessageWriteRepository $writeRepository,
        private readonly IUserPhotoPresignedUrlService $photoPresignedUrlService,
    ) {
    }

    /**
     * @param User $authenticatedUser
     * @return array<string, mixed>
     */
    public function buildInboxViewData(User $authenticatedUser): array
    {
        [$users, $unreadCounts, $latestMessages, $hasMoreThreads] = $this->getSidebarContext($authenticatedUser);

        return [
            'otherUser'      => null,
            'messages'       => collect(),
            'users'          => $users,
            'unreadCounts'   => $unreadCounts,
            'latestMessages' => $latestMessages,
            'maxFileUploads' => $this->getMaxFileUploads(),
            'maxFileSizeMb'  => $this->getMaxFileSizeMb(),
            'hasMoreHistory' => false,
            'hasMoreThreads' => $hasMoreThreads,
        ];
    }

    /**
     * @param User $authenticatedUser
     * @param User $otherUser
     * @return DirectMessagePageData
     */
    public function buildPageData(User $authenticatedUser, User $otherUser): DirectMessagePageData
    {
        $this->assertNotSelfConversation($authenticatedUser, $otherUser);
        $otherUser->loadMissing('photos');
        $this->photoPresignedUrlService->appendToUsers(collect([$otherUser]));

        $messages = $this->readRepository->getConversationMessages(
            $authenticatedUser->id,
            $otherUser->id,
            self::MESSAGE_PAGE_SIZE + 1,
        );
        $hasMoreHistory  = $messages->count() > self::MESSAGE_PAGE_SIZE;
        $visibleMessages = $hasMoreHistory
            ? $messages->slice(1)->values()
            : $messages;

        $this->writeRepository->markConversationAsSeen(
            $otherUser->id,
            $authenticatedUser->id,
        );

        [$users, $unreadCounts, $latestMessages, $hasMoreThreads] = $this->getSidebarContext($authenticatedUser);

        return new DirectMessagePageData(
            otherUser: $otherUser,
            messages: $visibleMessages,
            users: $users,
            unreadCounts: $unreadCounts,
            latestMessages: $latestMessages,
            maxFileUploads: $this->getMaxFileUploads(),
            maxFileSizeMb: $this->getMaxFileSizeMb(),
            hasMoreHistory: $hasMoreHistory,
            hasMoreThreads: $hasMoreThreads,
        );
    }

    /**
     * @return int
     */
    public function getMessagePageSize(): int
    {
        return self::MESSAGE_PAGE_SIZE;
    }

    /**
     * @param User $authenticatedUser
     * @return Collection<int, int>
     */
    public function getUnreadCounts(User $authenticatedUser): Collection
    {
        return $this->readRepository->getUnreadCounts($authenticatedUser->id);
    }

    /**
     * @param User $authenticatedUser
     * @param int $perPage
     * @param int $page
     * @return array{0: Collection<int, User>, 1: Collection<int, int>, 2: Collection<int, mixed>, 3: bool}
     */
    private function getSidebarContext(
        User $authenticatedUser,
        int $perPage = self::SIDEBAR_PAGE_SIZE,
        int $page = 1
    ): array {
        $paginator = $this->readRepository->getPaginatedSidebarUsers(
            $authenticatedUser->id,
            $perPage,
            $page,
        );
        $users     = collect($paginator->items());
        
        $this->photoPresignedUrlService->appendToUsers($users);

        $unreadCounts   = $this->readRepository->getUnreadCounts($authenticatedUser->id);
        $latestMessages = $this->readRepository->getLatestMessagesForUsers(
            $authenticatedUser->id,
            $users->pluck('id'),
        );

        return [$users, $unreadCounts, $latestMessages, $paginator->hasMorePages()];
    }

    /**
     * Fetch a paginated slice of the sidebar context.
     *
     * @param  User  $authenticatedUser
     * @param  int   $perPage
     * @param  int   $page
     * @param  string|null $search
     * @return array{threads: Collection, hasMore: bool, nextPage: int|null}
     */
    public function getPaginatedSidebar(
        User $authenticatedUser,
        int $perPage = self::SIDEBAR_PAGE_SIZE,
        int $page = 1,
        ?string $search = null
    ): array {
        $paginator = $this->readRepository->getPaginatedSidebarUsers(
            $authenticatedUser->id,
            $perPage,
            $page,
            $search,
        );
        $users     = collect($paginator->items());

        $this->photoPresignedUrlService->appendToUsers($users);

        $unreadCounts   = $this->readRepository->getUnreadCounts($authenticatedUser->id);
        $latestMessages = $this->readRepository->getLatestMessagesForUsers(
            $authenticatedUser->id,
            $users->pluck('id'),
        );

        return [
            'threads'  => $users->map(fn($user) => $this->formatThread(
                $user,
                $latestMessages->get($user->id),
                (int) ($unreadCounts[$user->id] ?? 0)
            ))->values(),
            'hasMore'  => $paginator->hasMorePages(),
            'nextPage' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
        ];
    }

    /**
     * @param User $user
     * @param mixed $latestMessage
     * @param int $unreadCount
     * @return array
     */
    private function formatThread(User $user, $latestMessage, int $unreadCount): array
    {
        $name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        if ($name === '') {
            $name = $user->name ?? ('User ' . $user->id);
        }

        return [
            'id'            => (int) $user->id,
            'uuid'          => (string) $user->uuid,
            'name'          => $name,
            'avatar_url'    => $user->presigned_avatar ?? null,
            'initials'      => $this->getInitials($name),
            'preview'       => $this->getPreview($latestMessage),
            'latest_at_iso' => $latestMessage?->created_at?->toIso8601String(),
            'unread_count'  => $unreadCount,
            'url'           => route('frontend.community.conversations', ['conversation' => $user->uuid]),
        ];
    }

    /**
     * @param string $name
     * @return string
     */
    private function getInitials(string $name): string
    {
        $parts = preg_split('/\s+/u', trim($name)) ?: [];
        $initials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn($part) => strtoupper(substr((string) $part, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'PP';
    }

    /**
     * @param mixed $message
     * @return string
     */
    private function getPreview($message): string
    {
        if (!$message) {
            return 'Start a conversation';
        }

        $preview = !empty($message->attachments)
            ? 'Photo attachment'
            : trim((string) ($message->body ?? ''));

        return $preview !== '' ? $preview : 'Start a conversation';
    }

    /**
     * @return int
     */
    private function getMaxFileUploads(): int
    {
        return (int) config('chat.max_file_uploads', 1);
    }

    /**
     * @return int
     */
    private function getMaxFileSizeMb(): int
    {
        return (int) config('chat.max_file_size_mb', 5);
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

    /**
     * @return int
     */
    public function getSidebarPageSize(): int
    {
        return self::SIDEBAR_PAGE_SIZE;
    }

    /**
     * @param User $sender
     * @param User $receiver
     * @return int
     */
    public function getUnreadCountForConversation(User $sender, User $receiver): int
    {
        return $this->readRepository->getUnreadCountForConversation($sender->id, $receiver->id);
    }
}
