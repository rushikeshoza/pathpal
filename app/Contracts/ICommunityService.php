<?php declare(strict_types=1);

// app/Contracts/ICommunityService.php

namespace App\Contracts;

use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface for community business actions.
 */
interface ICommunityService
{
    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @param User|null $user
     * @return array
     */
    public function getSuggestedProfiles(ProfileSearchCriteriaDTO $criteria, ?User $user = null): array;

    /**
     * @param int $senderId
     * @param int $receiverId
     * @return array
     */
    public function likeProfile(int $senderId, int $receiverId): array;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return array
     */
    public function getRecentQueue(ProfileSearchCriteriaDTO $criteria): array;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return array
     */
    public function getConnections(ProfileSearchCriteriaDTO $criteria): array;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return array
     */
    public function getYourLikes(ProfileSearchCriteriaDTO $criteria): array;

    /**
     * @param int $senderId
     * @param int $receiverId
     * @return array
     */
    public function unlikeProfile(int $senderId, int $receiverId): array;

    /**
     * @param int $userId
     * @param int $hiddenUserId
     * @return array
     */
    public function hideProfile(int $userId, int $hiddenUserId): array;

    /**
     * @param  int  $userA
     * @param  int  $userB
     * @return void
     */
    public function removeConnectionsAndLikes(int $userA, int $userB): void;

    /**
     * @param User $user
     * @return array
     */
    public function getProfileDetails(User $user): array;

    /**
     * @param User $user
     * @param bool $isAjax
     * @return mixed
     */
    public function validatePreferences(User $user, bool $isAjax): mixed;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @param User $user
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getSuggestedProfilesPaginator(
        ProfileSearchCriteriaDTO $criteria,
        User $user
    ): LengthAwarePaginator;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getConnectionsPaginator(
        ProfileSearchCriteriaDTO $criteria
    ): LengthAwarePaginator;

    /**
     * @param ProfileSearchCriteriaDTO $criteria
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getYourLikesPaginator(
        ProfileSearchCriteriaDTO $criteria
    ): LengthAwarePaginator;
}
