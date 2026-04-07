<?php declare(strict_types=1);
// app/Repositories/ProfileRepository.php

namespace App\Repositories;

use App\Contracts\IProfileRepository;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserBlock;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ProfileRepository
 *
 * Repository for profile management operations.
 */
final class ProfileRepository implements IProfileRepository
{
    /**
     * @param User      $userModel
     * @param UserProfile $userProfileModel
     * @param UserBlock $userBlockModel
     */
    public function __construct(
        private readonly User $userModel,
        private readonly UserProfile $userProfileModel,
        private readonly UserBlock $userBlockModel
    ) {
    }

    /**
     * Get user by ID.
     *
     * @param int $id
     * @return User|null
     */
    public function findUserById(int $id): ?User
    {
        return $this->userModel->find($id);
    }

    /**
     * Update user by ID.
     *
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function updateUser(int $id, array $data): bool
    {
        $user = $this->findUserById($id);
        if (!$user) {
            return false;
        }
        return $user->update($data);
    }

    /**
     * Update or create user profile.
     *
     * @param int   $userId
     * @param array $data
     * @return UserProfile
     */
    public function updateOrCreateProfile(int $userId, array $data): UserProfile
    {
        return $this->userProfileModel->updateOrCreate(
            ['user_id' => $userId],
            $data
        );
    }

    /**
     * Get blocked users for a given user.
     *
     * @param int $userId
     * @return LengthAwarePaginator
     */
    public function getBlockedUsers(int $userId): LengthAwarePaginator
    {
        return $this->userBlockModel->where('blocker_user_id', $userId)
            ->with('blockedUser')
            ->paginate(10);
    }

    /**
     * Unblock a user.
     *
     * @param int $blockerId
     * @param int $blockedId
     * @return bool
     */
    public function unblockUser(int $blockerId, int $blockedId): bool
    {
        return (bool) $this->userBlockModel->where('blocker_user_id', $blockerId)
            ->where('blocked_user_id', $blockedId)
            ->delete();
    }
}
