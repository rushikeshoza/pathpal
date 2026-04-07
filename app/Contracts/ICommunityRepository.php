<?php declare (strict_types = 1);

// app/Contracts/ICommunityRepository.php

namespace App\Contracts;

use App\DTO\Community\ProfileSearchCriteriaDTO;
use Illuminate\Database\Eloquent\Builder;

/**
 * Interface for community database operations.
 */
interface ICommunityRepository
{
    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Builder
     */
    public function getSuggestedProfilesQuery(ProfileSearchCriteriaDTO $criteria): Builder;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Builder
     */
    public function getYourLikesQuery(ProfileSearchCriteriaDTO $criteria): Builder;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Builder
     */
    public function getConnectionsQuery(ProfileSearchCriteriaDTO $criteria): Builder;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Builder
     */
    public function getRecentQueueQuery(ProfileSearchCriteriaDTO $criteria): Builder;

    /**
     * @param int $senderId
     * @param int $receiverId
     * @return bool
     */
    public function deleteLike(int $senderId, int $receiverId): bool;

    /**
     * @param int $senderId
     * @param int $receiverId
     * @return bool
     */
    public function deleteConnection(int $senderId, int $receiverId): bool;

    /**
     * @param int $userId
     * @param int $hiddenUserId
     * @return void
     */
    public function hideProfile(int $userId, int $hiddenUserId): void;

    /**
     * @param int $senderId
     * @param int $receiverId
     * @return bool
     */
    public function isLiked(int $senderId, int $receiverId): bool;

    /**
     * @param int $userA
     * @param int $userB
     * @return int
     */
    public function deleteMutualLikes(int $userA, int $userB): int;

    /**
     * @param int $userId1
     * @param int $userId2
     * @return bool
     */
    public function isConnected(int $userId1, int $userId2): bool;
}
