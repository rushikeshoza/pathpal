<?php declare(strict_types=1);

namespace App\Services;

use App\Contracts\IUserPhotoPresignedUrlService;
use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Models\User;
use App\Repositories\CommunityRepository;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Handles profile listing, matching, and preference validation flows.
 */
class CommunityMatchingService
{
    public function __construct(
        private readonly CommunityRepository $communityRepository,
        private readonly PaginationService $paginationService,
        private readonly SuggestedProfileCacheService $suggestedProfileCacheService,
        private readonly YourLikesCacheService $yourLikesCacheService,
        private readonly ConnectionCacheService $connectionCacheService,
        private readonly IUserPhotoPresignedUrlService $photoPresignedUrlService
    ) {
    }

    public function getSuggestedProfiles(
        ProfileSearchCriteriaDTO $criteria,
        mixed $user = null
    ): array {
        $user ??= auth()->user()?->loadMissing(['profile.city', 'preference']);

        $pageData = $this->suggestedProfileCacheService->getPageData($criteria, $user);
        $this->photoPresignedUrlService->appendToUsers(collect($pageData['data']));

        return [
            'success' => true,
            'message' => __('community.suggested_profiles_retrieved'),
            'data' => $pageData,
            'is_match' => false,
        ];
    }

    public function getRecentQueue(ProfileSearchCriteriaDTO $criteria): array
    {
        $query = $this->communityRepository->getRecentQueueQuery($criteria);
        $paginated = $this->paginationService->paginate($query, $criteria->perPage);
        $this->photoPresignedUrlService->appendToUsers(collect($paginated['data']));

        return [
            'success' => true,
            'message' => __('community.queue_retrieved'),
            'data' => $paginated,
            'is_match' => false,
        ];
    }

    public function getConnections(ProfileSearchCriteriaDTO $criteria): array
    {
        $pageData = $this->connectionCacheService->getPageData($criteria, $criteria->perPage);
        $this->photoPresignedUrlService->appendToUsers(collect($pageData['data']));

        return [
            'success' => true,
            'message' => __('community.connections_retrieved'),
            'data' => $pageData,
            'is_match' => false,
        ];
    }

    public function getYourLikes(ProfileSearchCriteriaDTO $criteria): array
    {
        $pageData = $this->yourLikesCacheService->getPageData($criteria, $criteria->perPage);
        $this->photoPresignedUrlService->appendToUsers(collect($pageData['data']));

        return [
            'success' => true,
            'message' => __('community.your_likes_retrieved'),
            'data' => $pageData,
            'is_match' => false,
        ];
    }

    public function validatePreferences(User $user, bool $isAjax): mixed
    {
        if (! $user->preference || ! $user->preference->relationship_type) {
            $data = [
                'success' => false,
                'message' => __('community.preferences_missing'),
            ];

            if ($isAjax) {
                return $data;
            }

            return [
                'view' => 'frontend.community.suggested-profiles',
                'data' => [
                    'profiles' => collect(),
                    'missing_preferences' => true,
                    'noSidebar' => true,
                ],
            ];
        }

        return null;
    }

    public function getSuggestedProfilesPaginator(
        ProfileSearchCriteriaDTO $criteria,
        User $user
    ): LengthAwarePaginator {
        return $this->suggestedProfileCacheService->getPaginator($criteria, $user);
    }

    public function getConnectionsPaginator(
        ProfileSearchCriteriaDTO $criteria
    ): LengthAwarePaginator {
        return $this->connectionCacheService->getPaginator($criteria, $criteria->perPage);
    }

    public function getYourLikesPaginator(
        ProfileSearchCriteriaDTO $criteria
    ): LengthAwarePaginator {
        return $this->yourLikesCacheService->getPaginator($criteria, $criteria->perPage);
    }
}
