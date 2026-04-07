<?php

namespace App\Services;

use App\Models\UserConnection;
use App\Repositories\ConnectionRepository;
use Illuminate\Support\Str;

/**
 * Handles creation and retrieval of mutual user connections.
 */
class ConnectionService
{
    /**
     * @var ConnectionRepository
     */
    protected ConnectionRepository $connectionRepository;

    /**
     * @var SuggestedProfileCacheService
     */
    protected SuggestedProfileCacheService $suggestedProfileCacheService;

    /**
     * @var YourLikesCacheService
     */
    protected YourLikesCacheService $yourLikesCacheService;

    /**
     * @var ConnectionCacheService
     */
    protected ConnectionCacheService $connectionCacheService;

    /**
     * ConnectionService constructor.
     *
     * @param ConnectionRepository $connectionRepository
     * @param SuggestedProfileCacheService $suggestedProfileCacheService
     * @param YourLikesCacheService $yourLikesCacheService
     * @param ConnectionCacheService $connectionCacheService
     */
    public function __construct(
        ConnectionRepository $connectionRepository,
        SuggestedProfileCacheService $suggestedProfileCacheService,
        YourLikesCacheService $yourLikesCacheService,
        ConnectionCacheService $connectionCacheService
    ) {
        $this->connectionRepository = $connectionRepository;
        $this->suggestedProfileCacheService = $suggestedProfileCacheService;
        $this->yourLikesCacheService = $yourLikesCacheService;
        $this->connectionCacheService = $connectionCacheService;
    }

    /**
     * Create a normalized connection pair and flush related caches for both users.
     *
     * @param int $userOneId
     * @param int $userTwoId
     * @return UserConnection
     */
    public function createConnection(int $userOneId, int $userTwoId): UserConnection
    {
        $ids = [$userOneId, $userTwoId];
        sort($ids);

        $connection = $this->connectionRepository->firstOrCreateConnection(
            $ids[0],
            $ids[1],
            (string) Str::uuid()
        );

        foreach ($ids as $userId) {
            $this->suggestedProfileCacheService->flush($userId);
            $this->yourLikesCacheService->flush($userId);
            $this->connectionCacheService->flush($userId);
        }

        return $connection;
    }

    /**
     * Return paginated connections for the given user.
     *
     * @param int $userId
     * @return mixed
     */
    public function getConnections(int $userId)
    {
        return $this->connectionRepository->getConnectionsForUser($userId);
    }
}
