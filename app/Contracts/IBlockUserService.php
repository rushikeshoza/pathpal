<?php declare(strict_types=1);

// app/Contracts/IBlockUserService.php

namespace App\Contracts;

/**
 * Contract for blocking and unblocking users.
 */
interface IBlockUserService
{
    /**
     * Block a user, preventing interaction in both directions.
     *
     * @param  int  $blockerId
     * @param  int  $blockedId
     * @return void
     */
    public function block(int $blockerId, int $blockedId): void;

    /**
     * Remove the block between two users.
     *
     * @param  int  $blockerId
     * @param  int  $blockedId
     * @return void
     */
    public function unblock(int $blockerId, int $blockedId): void;

    /**
     * Determine whether one user has blocked the other (in either direction).
     *
     * @param  int  $userA
     * @param  int  $userB
     * @return bool
     */
    public function isBlocked(int $userA, int $userB): bool;
}
