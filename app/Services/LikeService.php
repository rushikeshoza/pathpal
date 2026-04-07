<?php

namespace App\Services;

use App\Repositories\CommunityRepository;
use Illuminate\Support\Facades\DB;

/**
 * Handles like and unlike actions, including mutual-like detection.
 */
class LikeService
{
    /**
     * @var CommunityRepository
     */
    protected CommunityRepository $communityRepository;

    /**
     * @var ConnectionService
     */
    protected ConnectionService $connectionService;

    /**
     * @var SuggestedProfileCacheService
     */
    protected SuggestedProfileCacheService $suggestedProfileCacheService;

    /**
     * @var YourLikesCacheService
     */
    protected YourLikesCacheService $yourLikesCacheService;

    /**
     * @var ConnectionCacheService
     */
    protected ConnectionCacheService $connectionCacheService;

    /**
     * LikeService constructor.
     *
     * @param CommunityRepository $communityRepository
     * @param ConnectionService $connectionService
     * @param SuggestedProfileCacheService $suggestedProfileCacheService
     * @param YourLikesCacheService $yourLikesCacheService
     * @param ConnectionCacheService $connectionCacheService
     */
    public function __construct(
        CommunityRepository $communityRepository,
        ConnectionService $connectionService,
        SuggestedProfileCacheService $suggestedProfileCacheService,
        YourLikesCacheService $yourLikesCacheService,
        ConnectionCacheService $connectionCacheService
    ) {
        $this->communityRepository = $communityRepository;
        $this->connectionService = $connectionService;
        $this->suggestedProfileCacheService = $suggestedProfileCacheService;
        $this->yourLikesCacheService = $yourLikesCacheService;
        $this->connectionCacheService = $connectionCacheService;
    }

    /**
     * Store a like and promote it to a connection when the other user already liked back.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return array
     */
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

            $mutualLike = $this->communityRepository->hasLike($receiverId, $senderId);

            $isMatch = false;
            if ($mutualLike) {
                $this->connectionService->createConnection($senderId, $receiverId);
                $isMatch = true;
            }

            $this->suggestedProfileCacheService->flush($senderId);
            $this->yourLikesCacheService->flush($senderId);
            $this->connectionCacheService->flush($senderId);

            return [
                'success' => true,
                'is_match' => $isMatch,
                'message' => $isMatch
                    ? __('community.new_connection')
                    : __('community.like_success'),
                'data' => [],
            ];
        });
    }

    /**
     * Soft-delete a like and clear the sender's cached community lists.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return array
     */
    public function unlikeProfile(int $senderId, int $receiverId): array
    {
        $deleted = (bool) $this->communityRepository->deleteLike($senderId, $receiverId);

        if ($deleted) {
            $this->suggestedProfileCacheService->flush($senderId);
            $this->yourLikesCacheService->flush($senderId);
            $this->connectionCacheService->flush($senderId);

            return [
                'success' => true,
                'message' => __('community.unlike_success'),
                'is_match' => false,
                'data' => [],
            ];
        }

        return [
            'success' => false,
            'message' => __('community.like_not_found'),
            'is_match' => false,
            'data' => [],
        ];
    }
}
