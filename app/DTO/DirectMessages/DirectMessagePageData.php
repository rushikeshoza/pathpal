<?php
namespace App\DTO\DirectMessages;

use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Carries the complete direct-message page state required by the DM view.
 */
class DirectMessagePageData
{
    /**
     * Create a DTO containing the selected user, sidebar context, and file limits.
     *
     * @param Collection<int, mixed> $messages
     * @param Collection<int, User> $users
     * @param Collection<int, int> $unreadCounts
     * @param Collection<int, mixed> $latestMessages
     */
    public function __construct(
        public readonly User $otherUser,
        public readonly Collection $messages,
        public readonly Collection $users,
        public readonly Collection $unreadCounts,
        public readonly Collection $latestMessages,
        public readonly int $maxFileUploads,
        public readonly int $maxFileSizeMb,
        public readonly bool $hasMoreHistory,
        public readonly bool $hasMoreThreads,
    ) {
    }

    /**
     * Flatten the page DTO into a Blade-ready associative array.
     *
     * @return array{
     *     otherUser: User,
     *     messages: Collection<int, mixed>,
     *     users: Collection<int, User>,
     *     unreadCounts: Collection<int, int>,
     *     latestMessages: Collection<int, mixed>,
     *     maxFileUploads: int,
     *     maxFileSizeMb: int,
     *     hasMoreHistory: bool,
     *     hasMoreThreads: bool
     * }
     */
    public function toViewData(): array
    {
        return [
            'otherUser'      => $this->otherUser,
            'messages'       => $this->messages,
            'users'          => $this->users,
            'unreadCounts'   => $this->unreadCounts,
            'latestMessages' => $this->latestMessages,
            'maxFileUploads' => $this->maxFileUploads,
            'maxFileSizeMb'  => $this->maxFileSizeMb,
            'hasMoreHistory' => $this->hasMoreHistory,
            'hasMoreThreads' => $this->hasMoreThreads,
        ];
    }
}
