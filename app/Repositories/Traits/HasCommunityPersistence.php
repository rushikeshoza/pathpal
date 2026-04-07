<?php declare(strict_types=1);

namespace App\Repositories\Traits;

use App\Models\UserHiddenProfile;
use App\Models\UserLike;

/**
 * Provides write-side community persistence helpers.
 */
trait HasCommunityPersistence
{
    /**
     * Persist a hidden-profile relation if it does not already exist.
     *
     * @param int $userId
     * @param int $hiddenUserId
     * @return UserHiddenProfile
     */
    public function hideProfile(int $userId, int $hiddenUserId): void
    {
        $this->userHiddenProfileRepository->hideProfile($userId, $hiddenUserId);
    }

    /**
     * Find a like between two users including soft-deleted records.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return UserLike|null
     */
    public function findLikeWithTrashed(int $senderId, int $receiverId): ?UserLike
    {
        return $this->userLikeRepository->findWithTrashed($senderId, $receiverId);
    }

    /**
     * Restore a soft-deleted like.
     *
     * @param UserLike $like
     * @return bool
     */
    public function restoreLike(UserLike $like): bool
    {
        return $this->userLikeRepository->restoreLike($like);
    }

    /**
     * Create a new like between two users.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return UserLike
     */
    public function createLike(int $senderId, int $receiverId): UserLike
    {
        return $this->userLikeRepository->createLike($senderId, $receiverId);
    }

    /**
     * Determine whether the reverse like already exists.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return bool
     */
    public function hasLike(int $senderId, int $receiverId): bool
    {
        return $this->userLikeRepository->hasLike($senderId, $receiverId);
    }

    /**
     * Delete a like between two users.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return mixed
     */
    public function deleteLike(int $senderId, int $receiverId): bool
    {
        return (bool) $this->userLikeRepository->deleteBetweenUsers($senderId, $receiverId);
    }

    /**
     * Delete a mutual connection regardless of storage order.
     *
     * @param int $userIdOne
     * @param int $userIdTwo
     * @return mixed
     */
    public function deleteConnection(int $userIdOne, int $userIdTwo): bool
    {
        return (bool) $this->connectionRepository->deleteBetweenUsers($userIdOne, $userIdTwo);
    }

    /**
     * Delete likes in both directions between two users.
     *
     * @param int $userA
     * @param int $userB
     * @return int
     */
    public function deleteMutualLikes(int $userA, int $userB): int
    {
        return $this->userLikeRepository->deleteMutualLikes($userA, $userB);
    }

    /**
     * @param int $senderId
     * @param int $receiverId
     * @return bool
     */
    public function isLiked(int $senderId, int $receiverId): bool
    {
        return $this->userLikeRepository->hasLike($senderId, $receiverId);
    }

    /**
     * @param int $userId1
     * @param int $userId2
     * @return bool
     */
    public function isConnected(int $userId1, int $userId2): bool
    {
        return $this->connectionRepository->isConnected($userId1, $userId2);
    }
}
