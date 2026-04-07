<?php declare(strict_types=1);

namespace App\Services;

use App\DTO\Community\ProfileSearchCriteriaDTO;
use App\Repositories\CommunityRepository;
use App\Services\Concerns\InteractsWithTaggedCache;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Caches the "Your Likes" listing per user and search term.
 */
class YourLikesCacheService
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
     * YourLikesCacheService constructor.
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
     * Return the cached collection for the current likes criteria.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @return Collection
     */
    public function getCollection(ProfileSearchCriteriaDTO $criteria): Collection
    {
        $key = $this->key($criteria);

        return $this->taggedStore($this->tags($criteria->userId))
            ->remember($key, self::TTL_SECONDS, function () use ($criteria) {
                return $this->communityRepository->getYourLikesQuery($criteria)->get();
            });
    }

    /**
     * Return a paginator built from the cached likes collection.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginator(
        ProfileSearchCriteriaDTO $criteria,
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->paginationService->paginateCollection(
            $this->getCollection($criteria),
            $perPage
        );
    }

    /**
     * Return the cached likes result in the API pagination payload shape.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @param int $perPage
     * @return array
     */
    public function getPageData(ProfileSearchCriteriaDTO $criteria, int $perPage = 15): array
    {
        return $this->paginationService->paginate(
            $this->getCollection($criteria),
            $perPage
        );
    }

    /**
     * Clear cached likes data for the given user.
     *
     * @param int $userId
     * @return void
     */
    public function flush(int $userId): void
    {
        $this->taggedStore($this->tags($userId))->flush();
    }

    /**
     * Build the cache key for the likes listing.
     *
     * @param ProfileSearchCriteriaDTO $criteria
     * @return string
     */
    public function key(ProfileSearchCriteriaDTO $criteria): string
    {
        $baseKey = sprintf('your_likes_%d', $criteria->userId);

        if (! $criteria->search) {
            return $baseKey;
        }

        return sprintf('%s_%s', $baseKey, md5($criteria->search));
    }

    /**
     * Return the cache tags used for likes entries.
     *
     * @param int $userId
     * @return array
     */
    protected function tags(int $userId): array
    {
        return [...$this->userTags($userId), 'your_likes'];
    }
}
