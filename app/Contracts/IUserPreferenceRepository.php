<?php declare(strict_types=1);

namespace App\Contracts;

use App\DTO\UserPreference\UserPreferenceDTO;
use App\Models\UserPreference;

/**
 * Interface IUserPreferenceRepository
 *
 * @package App\Contracts
 */
interface IUserPreferenceRepository extends BaseRepositoryInterface
{
    /**
     * Find user preference by user ID.
     *
     * @param int $userId
     * @return UserPreference|null
     */
    public function findByUserId(int $userId): ?UserPreference;

    /**
     * Update or create user preference by user ID.
     *
     * @param int $userId
     * @param UserPreferenceDTO $dto
     * @return UserPreference
     */
    public function updateOrCreateByUserId(int $userId, UserPreferenceDTO $dto): UserPreference;
}
