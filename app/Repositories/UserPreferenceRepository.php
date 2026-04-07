<?php declare(strict_types=1);

// app/Repositories/UserPreferenceRepository.php

namespace App\Repositories;

use App\Contracts\IUserPreferenceRepository;
use App\DTO\UserPreference\UserPreferenceDTO;
use App\Models\UserPreference;

/**
 * Class UserPreferenceRepository
 *
 * @package App\Repositories
 */
class UserPreferenceRepository extends BaseRepository implements IUserPreferenceRepository
{
    /**
     * @param UserPreference $model
     */
    public function __construct(UserPreference $model)
    {
        $this->model = $model;
    }

    /**
     * @param int $userId
     * @return UserPreference|null
     */
    public function findByUserId(int $userId): ?UserPreference
    {
        /** @var UserPreference|null $preference */
        return $this->model->where('user_id', $userId)->first();
    }

    /**
     * @param int $userId
     * @param UserPreferenceDTO $dto
     * @return UserPreference
     */
    public function updateOrCreateByUserId(int $userId, UserPreferenceDTO $dto): UserPreference
    {
        /** @var UserPreference $preference */
        return $this->model->updateOrCreate(
            ['user_id' => $userId],
            $dto->toArray()
        );
    }
}
