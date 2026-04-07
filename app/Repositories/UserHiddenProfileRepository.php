<?php

namespace App\Repositories;

use App\Models\UserHiddenProfile;

/**
 * Handles persistence operations for hidden community profiles.
 */
class UserHiddenProfileRepository extends BaseRepository
{
    /**
     * UserHiddenProfileRepository constructor.
     *
     * @param UserHiddenProfile $model
     */
    public function __construct(UserHiddenProfile $model)
    {
        parent::__construct($model);
    }

    /**
     * Persist a hidden-profile relation if it does not already exist.
     *
     * @param int $userId
     * @param int $hiddenUserId
     * @return UserHiddenProfile
     */
    public function hideProfile(int $userId, int $hiddenUserId): UserHiddenProfile
    {
        return $this->model->firstOrCreate([
            'user_id' => $userId,
            'hidden_user_id' => $hiddenUserId,
        ]);
    }
}
