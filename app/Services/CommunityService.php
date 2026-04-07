<?php declare(strict_types=1);

namespace App\Services;

use App\Contracts\ICommunityService;
use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Public facade for community actions delegated to focused services.
 */
class CommunityService implements ICommunityService
{
    public function __construct(
        private readonly CommunityMatchingService $matchingService,
        private readonly CommunityInteractionService $interactionService,
        private readonly CommunityVisibilityService $visibilityService
    ) {
    }

    public function getSuggestedProfiles(
        ProfileSearchCriteriaDTO $criteria,
        $user = null
    ): array {
        return $this->matchingService->getSuggestedProfiles($criteria, $user);
    }

    public function likeProfile(int $senderId, int $receiverId): array
    {
        return $this->interactionService->likeProfile($senderId, $receiverId);
    }

    public function getRecentQueue(ProfileSearchCriteriaDTO $criteria): array
    {
        return $this->matchingService->getRecentQueue($criteria);
    }

    public function getConnections(ProfileSearchCriteriaDTO $criteria): array
    {
        return $this->matchingService->getConnections($criteria);
    }

    public function getYourLikes(ProfileSearchCriteriaDTO $criteria): array
    {
        return $this->matchingService->getYourLikes($criteria);
    }

    public function unlikeProfile(int $senderId, int $receiverId): array
    {
        return $this->interactionService->unlikeProfile($senderId, $receiverId);
    }

    public function hideProfile(int $userId, int $hiddenUserId): array
    {
        return $this->interactionService->hideProfile($userId, $hiddenUserId);
    }

    public function removeConnectionsAndLikes(int $userA, int $userB): void
    {
        $this->interactionService->removeConnectionsAndLikes($userA, $userB);
    }

    public function getProfileDetails(User $user): array
    {
        return $this->visibilityService->getProfileDetails($user);
    }

    public function validatePreferences(User $user, bool $isAjax): mixed
    {
        return $this->matchingService->validatePreferences($user, $isAjax);
    }

    public function getSuggestedProfilesPaginator(
        ProfileSearchCriteriaDTO $criteria,
        User $user
    ): LengthAwarePaginator {
        return $this->matchingService->getSuggestedProfilesPaginator($criteria, $user);
    }

    public function getConnectionsPaginator(
        ProfileSearchCriteriaDTO $criteria
    ): LengthAwarePaginator {
        return $this->matchingService->getConnectionsPaginator($criteria);
    }

    public function getYourLikesPaginator(
        ProfileSearchCriteriaDTO $criteria
    ): LengthAwarePaginator {
        return $this->matchingService->getYourLikesPaginator($criteria);
    }
}
