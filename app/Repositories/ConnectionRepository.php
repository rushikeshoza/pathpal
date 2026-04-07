<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\UserConnection;

/**
 * Class ConnectionRepository
 *
 * Repository for handling user connection data queries.
 */
class ConnectionRepository extends BaseRepository
{
    /**
     * ConnectionRepository constructor.
     *
     * @param UserConnection $model
     */
    public function __construct(UserConnection $model)
    {
        parent::__construct($model);
    }

    /**
     * Create or retrieve a mutual connection between two users.
     *
     * @param int $userOneId
     * @param int $userTwoId
     * @param string $uuid
     * @return UserConnection
     */
    public function firstOrCreateConnection(int $userOneId, int $userTwoId, string $uuid): UserConnection
    {
        return $this->model->firstOrCreate(
            ['user_one' => $userOneId, 'user_two' => $userTwoId],
            ['uuid' => $uuid, 'connected_at' => now()]
        );
    }

    /**
     * Get paginated connections for a user.
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getConnectionsForUser(int $userId, int $perPage = 15)
    {
        return $this->model->where('user_one', $userId)
            ->orWhere('user_two', $userId)
            ->with(['userOne.profile', 'userTwo.profile'])
            ->paginate($perPage);
    }

    /**
     * Delete a mutual connection regardless of storage order.
     *
     * @param int $userIdOne
     * @param int $userIdTwo
     * @return mixed
     */
    public function deleteBetweenUsers(int $userIdOne, int $userIdTwo)
    {
        return $this->model
            ->where(function ($query) use ($userIdOne, $userIdTwo) {
                $query->where('user_one', $userIdOne)
                    ->where('user_two', $userIdTwo);
            })
            ->orWhere(function ($query) use ($userIdOne, $userIdTwo) {
                $query->where('user_one', $userIdTwo)
                    ->where('user_two', $userIdOne);
            })
            ->delete();
    }

    /**
     * Determine whether two users are already connected, regardless of row order.
     *
     * @param int $userIdOne
     * @param int $userIdTwo
     * @return bool
     */
    public function isConnected(int $userIdOne, int $userIdTwo): bool
    {
        return $this->model
            ->where(function ($query) use ($userIdOne, $userIdTwo) {
                $query->where('user_one', $userIdOne)
                    ->where('user_two', $userIdTwo);
            })
            ->orWhere(function ($query) use ($userIdOne, $userIdTwo) {
                $query->where('user_one', $userIdTwo)
                    ->where('user_two', $userIdOne);
            })
            ->exists();
    }
}
