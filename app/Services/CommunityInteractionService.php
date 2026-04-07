<?php declare (strict_types = 1);

namespace App\Services;

use App\Repositories\CommunityRepository;
use Illuminate\Support\Facades\DB;

/**
 * Handles community interactions such as likes, hiding, and connection cleanup.
 */
class CommunityInteractionService
{
    public function __construct(
        private readonly CommunityRepository $communityRepository,
        private readonly SuggestedProfileCacheService $suggestedProfileCacheService,
        private readonly YourLikesCacheService $yourLikesCacheService,
        private readonly ConnectionCacheService $connectionCacheService,
        private readonly ConnectionService $connectionService
    ) {
    }

    public function likeProfile(int $senderId, int $receiverId): array
    {
        return DB::transaction(function () use ($senderId, $receiverId) {
            $like = $this->communityRepository->findLikeWithTrashed($senderId, $receiverId);

            if ($like) {
                if ($like->trashed()) {
                    $this->communityRepository->restoreLike($like);
                } else {
                    return [
                        'success' => false,
                        'message' => __('community.already_liked'),
                    ];
                }
            } else {
                $this->communityRepository->createLike($senderId, $receiverId);
            }

            $isMatch = false;
            if ($this->communityRepository->hasLike($receiverId, $senderId)) {
                $this->connectionService->createConnection($senderId, $receiverId);
                $isMatch = true;
            }

            $this->flushCommunityCaches($senderId);

            return [
                'success'  => true,
                'is_match' => $isMatch,
                'message'  => $isMatch
                    ? __('community.new_connection')
                    : __('community.like_success'),
                'data'     => [],
            ];
        });
    }

    public function unlikeProfile(int $senderId, int $receiverId): array
    {
        $deleted = $this->communityRepository->deleteLike($senderId, $receiverId);

        if ($deleted) {
            $this->communityRepository->deleteConnection($senderId, $receiverId);
            $this->flushCommunityCaches($senderId);
        }

        return [
            'success'  => (bool) $deleted,
            'message'  => $deleted
                ? __('community.unlike_success')
                : __('community.unlike_failed'),
            'is_match' => false,
        ];
    }

    public function hideProfile(int $userId, int $hiddenUserId): array
    {
        $this->communityRepository->hideProfile($userId, $hiddenUserId);
        $this->suggestedProfileCacheService->flush($userId);

        return [
            'success' => true,
            'message' => __('community.profile_hidden'),
        ];
    }

    public function removeConnectionsAndLikes(int $userA, int $userB): void
    {
        $this->communityRepository->deleteMutualLikes($userA, $userB);
        $this->communityRepository->deleteConnection($userA, $userB);

        $this->flushCommunityCaches($userA);
        $this->flushCommunityCaches($userB);
    }

    private function flushCommunityCaches(int $userId): void
    {
        $this->suggestedProfileCacheService->flush($userId);
        $this->yourLikesCacheService->flush($userId);
        $this->connectionCacheService->flush($userId);
    }
}
