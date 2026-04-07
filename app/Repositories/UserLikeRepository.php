<?php

namespace App\Repositories;

use App\Models\UserLike;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Handles persistence operations for user likes.
 */
class UserLikeRepository extends BaseRepository
{
    /**
     * UserLikeRepository constructor.
     *
     * @param UserLike $model
     */
    public function __construct(UserLike $model)
    {
        parent::__construct($model);
    }

    /**
     * Find a like between two users including soft-deleted records.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return UserLike|null
     */
    public function findWithTrashed(int $senderId, int $receiverId): ?UserLike
    {
        return $this->model->newQueryWithoutScope(SoftDeletingScope::class)
            ->where('sender', $senderId)
            ->where('receiver', $receiverId)
            ->first();
    }

    /**
     * Restore a soft-deleted like.
     *
     * @param UserLike $like
     * @return bool
     */
    public function restoreLike(UserLike $like): bool
    {
        return (bool) $like->restore();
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
        return $this->create([
            'sender' => $senderId,
            'receiver' => $receiverId,
        ]);
    }

    /**
     * Determine whether a like already exists.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return bool
     */
    public function hasLike(int $senderId, int $receiverId): bool
    {
        return $this->model->where('sender', $senderId)
            ->where('receiver', $receiverId)
            ->exists();
    }

    /**
     * Delete a like between two users in one direction.
     *
     * @param int $senderId
     * @param int $receiverId
     * @return int
     */
    public function deleteBetweenUsers(int $senderId, int $receiverId): int
    {
        return $this->model->where('sender', $senderId)
            ->where('receiver', $receiverId)
            ->delete();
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
        return $this->model->where(function ($query) use ($userA, $userB) {
            $query->where('sender', $userA)
                ->where('receiver', $userB);
        })
        ->orWhere(function ($query) use ($userA, $userB) {
            $query->where('sender', $userB)
                ->where('receiver', $userA);
        })
        ->delete();
    }
}
