<?php declare(strict_types=1);

namespace App\Services;

use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Models\User;
use App\Repositories\CommunityRepository;
use App\Services\Concerns\InteractsWithTaggedCache;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Caches suggested-profile query results per user and preference combination.
 */
class SuggestedProfileCacheService
{
    use InteractsWithTaggedCache;

    /**
     * @var CommunityRepository
     */
    protected CommunityRepository $communityRepository;

    /**
     * @var PaginationService
     */
    protected PaginationService $paginationService;

    /**
     * SuggestedProfileCacheService constructor.
     *
     * @param CommunityRepository $communityRepository
     * @param PaginationService $paginationService
     */
    public function __construct(
        CommunityRepository $communityRepository,
        PaginationService $paginationService
    ) {
        $this->communityRepository = $communityRepository;
        $this->paginationService = $paginationService;
    }

    /**
     * Return the cached suggested-profile collection for the current criteria.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @param User $user
     * @return Collection
     */
    public function getCollection(ProfileSearchCriteriaDTO $criteria, User $user): Collection
    {
        $key = $this->key($criteria, $user);

        return $this->taggedStore($this->tags($criteria->userId))
            ->remember($key, self::TTL_SECONDS, function () use ($criteria, $user) {
                return $this->communityRepository
                    ->getSuggestedProfilesQuery($criteria, $user)
                    ->get();
            });
    }

    /**
     * Return a paginator built from the cached collection.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @param User $user
     * @return LengthAwarePaginator
     */
    public function getPaginator(
        ProfileSearchCriteriaDTO $criteria,
        User $user
    ): LengthAwarePaginator {
        return $this->paginationService->paginateCollection(
            $this->getCollection($criteria, $user),
            $criteria->perPage
        );
    }

    /**
     * Return the cached result in the API pagination payload shape.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @param User $user
     * @return array
     */
    public function getPageData(ProfileSearchCriteriaDTO $criteria, User $user): array
    {
        return $this->paginationService->paginate(
            $this->getCollection($criteria, $user),
            $criteria->perPage
        );
    }

    /**
     * Clear cached suggested-profile data for the given user.
     *
     * @param int $userId
     * @return void
     */
    public function flush(int $userId): void
    {
        $this->taggedStore($this->tags($userId))->flush();
    }

    /**
     * Build the cache key from the active filters and profile-dependent preference values.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @param User $user
     * @return string
     */
    public function key(ProfileSearchCriteriaDTO $criteria, User $user): string
    {
        $preference = $user->preference;
        $profile = $user->profile;

        $filters = [
            'query' => $criteria->search,
            'interested_in_gender' => $criteria->interestedInGender,
            'relationship_type' => $criteria->relationshipType,
            'min_age' => $preference?->min_age,
            'max_age' => $preference?->max_age,
            'match_grief' => $preference?->match_grief,
            'children' => $preference?->children,
            'pets' => $preference?->pets,
            'ethnicity' => $preference?->ethnicity,
            'religion' => $preference?->religion,
            'education_level' => $preference?->education_level,
            'max_distance_km' => $preference?->max_distance_km,
            'profile_grief' => $profile?->grief,
            'profile_city_id' => $profile?->city_id,
            'profile_latitude' => $profile?->city?->latitude,
            'profile_longitude' => $profile?->city?->longitude,
        ];

        return sprintf(
            'suggested_profiles_%d_%s',
            $criteria->userId,
            md5(json_encode($filters))
        );
    }

    /**
     * Return the cache tags used for suggested-profile entries.
     *
     * @param int $userId
     * @return array
     */
    protected function tags(int $userId): array
    {
        return [...$this->userTags($userId), 'suggested_profiles'];
    }
}
