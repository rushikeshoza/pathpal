<?php declare(strict_types=1);
// app/Contracts/IProfileRepository.php

namespace App\Contracts;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface IProfileRepository
 */
interface IProfileRepository
{
    /**
     * @param  int  $id
     * @return User|null
     */
    public function findUserById(int $id): ?User;

    /**
     * @param  int    $id
     * @param  array  $data
     * @return bool
     */
    public function updateUser(int $id, array $data): bool;

    /**
     * @param  int    $userId
     * @param  array  $data
     * @return UserProfile
     */
    public function updateOrCreateProfile(int $userId, array $data): UserProfile;

    /**
     * @param  int  $userId
     * @return LengthAwarePaginator
     */
    public function getBlockedUsers(int $userId): LengthAwarePaginator;

    /**
     * @param  int  $blockerId
     * @param  int  $blockedId
     * @return bool
     */
    public function unblockUser(int $blockerId, int $blockedId): bool;
}
