<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\UserProfile;

/**
 * Class UserProfileRepository
 *
 * Repository class for interacting with the `UserProfile` model.
 *
 * @package App\Repositories
 */
class UserProfileRepository extends BaseRepository
{
    /**
     * UserProfileRepository constructor.
     *
     * @param  UserProfile  $model  The underlying model for the repository.
     */
    public function __construct(UserProfile $model)
    {
        parent::__construct($model);
    }

    /**
     * Find user profile by user id.
     *
     * @param  int  $userId
     * @return UserProfile|null
     */
    public function findByUserId(int $userId): ?UserProfile
    {
        return $this->model->where('user_id', $userId)->first();
    }

    /**
     * Update or create user profile by user id.
     *
     * @param  int                    $userId
     * @param  array<string, mixed>  $payload
     * @return UserProfile
     */
    public function updateOrCreateByUserId(int $userId, array $payload): UserProfile
    {
        return $this->model->updateOrCreate(['user_id' => $userId], $payload);
    }
}


