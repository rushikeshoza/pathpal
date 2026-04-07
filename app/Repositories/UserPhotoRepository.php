<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\UserPhoto;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class UserPhotoRepository
 *
 * Repository for managing UserPhoto model.
 *
 * @package App\Repositories
 */
class UserPhotoRepository extends BaseRepository
{
    /**
     * UserPhotoRepository constructor.
     *
     * @param  UserPhoto  $model
     */
    public function __construct(UserPhoto $model)
    {
        parent::__construct($model);
    }

    /**
     * Update or create user photo.
     *
     * @param  array  $attributes
     * @param  array  $values
     * @return UserPhoto
     */
    public function updateOrCreate(array $attributes, array $values): UserPhoto
    {
        return $this->model->updateOrCreate($attributes, $values);
    }

    /**
     * Get all photos for a user.
     *
     * @param  int  $userId
     * @return Collection<int, UserPhoto>
     */
    public function getByUserId(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->orderBy('position', 'asc')->get();
    }

    /**
     * Get photo by position for a user.
     *
     * @param  int  $userId
     * @param  int  $position
     * @return UserPhoto|null
     */
    public function findByUserIdAndPosition(int $userId, int $position): ?UserPhoto
    {
        return $this->model->where('user_id', $userId)->where('position', $position)->first();
    }

    /**
     * Delete photo by user id and position.
     *
     * @param  int  $userId
     * @param  int  $position
     * @return bool
     */
    public function deleteByUserIdAndPosition(int $userId, int $position): bool
    {
        return (bool) $this->model->where('user_id', $userId)->where('position', $position)->delete();
    }
}
