<?php declare(strict_types=1);

// app/Repositories/UserBlockRepository.php

namespace App\Repositories;

use App\Models\UserBlock;
use Illuminate\Support\Str;

/**
 * Handles all database operations for the user_blocks table.
 */
class UserBlockRepository
{
    /**
     * Insert a new block record. Silently ignores duplicate-key errors.
     *
     * @param  int  $blockerId
     * @param  int  $blockedId
     * @return void
     */
    public function create(int $blockerId, int $blockedId): void
    {
        UserBlock::firstOrCreate(
            ['blocker_user_id' => $blockerId, 'blocked_user_id' => $blockedId],
            ['uuid' => (string) Str::uuid()],
        );
    }

    /**
     * Remove a block record. No-ops gracefully when no row is found.
     *
     * @param  int  $blockerId
     * @param  int  $blockedId
     * @return void
     */
    public function delete(int $blockerId, int $blockedId): void
    {
        UserBlock::where('blocker_user_id', $blockerId)
            ->where('blocked_user_id', $blockedId)
            ->delete();
    }

    /**
     * Determine whether a block exists in either direction.
     *
     * @param  int  $userA
     * @param  int  $userB
     * @return bool
     */
    public function exists(int $userA, int $userB): bool
    {
        return UserBlock::where(function ($q) use ($userA, $userB) {
            $q->where('blocker_user_id', $userA)
              ->where('blocked_user_id', $userB);
        })->orWhere(function ($q) use ($userA, $userB) {
            $q->where('blocker_user_id', $userB)
              ->where('blocked_user_id', $userA);
        })->exists();
    }

    /**
     * Return IDs that the given user has blocked.
     *
     * @param  int  $userId
     * @return int[]
     */
    public function getBlockedIdsByUser(int $userId): array
    {
        return UserBlock::where('blocker_user_id', $userId)
            ->pluck('blocked_user_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Return IDs that have blocked the given user.
     *
     * @param  int  $userId
     * @return int[]
     */
    public function getBlockerIdsByUser(int $userId): array
    {
        return UserBlock::where('blocked_user_id', $userId)
            ->pluck('blocker_user_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}
