<?php declare(strict_types=1);

// app/Services/Community/BlockUserService.php

namespace App\Services\Community;

use App\Contracts\IBlockUserService;
use App\Contracts\ICommunityService;
use App\Repositories\UserBlockRepository;


/**
 * Handles block and unblock operations between users.
 */
class BlockUserService implements IBlockUserService
{
    /**
     * @param  UserBlockRepository  $userBlockRepository
     * @param  ICommunityService    $communityService
     */
    public function __construct(
        private readonly UserBlockRepository $userBlockRepository,
        private readonly ICommunityService $communityService,
    ) {
    }


    /**
     * Block a user. Idempotent — safe to call multiple times.
     *
     * @param  int  $blockerId
     * @param  int  $blockedId
     * @return void
     */
    public function block(int $blockerId, int $blockedId): void
    {
        $this->userBlockRepository->create($blockerId, $blockedId);

        // Also hide profiles in both directions to ensure invisibility across all community contexts
        $this->communityService->hideProfile($blockerId, $blockedId);
        $this->communityService->hideProfile($blockedId, $blockerId);

        // Remove any existing connections or likes between the two users
        $this->communityService->removeConnectionsAndLikes($blockerId, $blockedId);
    }


    /**
     * Remove the block between two users.
     *
     * @param  int  $blockerId
     * @param  int  $blockedId
     * @return void
     */
    public function unblock(int $blockerId, int $blockedId): void
    {
        $this->userBlockRepository->delete($blockerId, $blockedId);
    }

    /**
     * Determine whether a block exists in either direction.
     *
     * @param  int  $userA
     * @param  int  $userB
     * @return bool
     */
    public function isBlocked(int $userA, int $userB): bool
    {
        return $this->userBlockRepository->exists($userA, $userB);
    }
}
