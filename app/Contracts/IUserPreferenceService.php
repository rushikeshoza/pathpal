<?php declare(strict_types=1);

namespace App\Contracts;

use App\Models\User;
use App\Models\UserPreference;

/**
 * Interface IUserPreferenceService
 *
 * @package App\Contracts
 */
interface IUserPreferenceService
{
    /**
     * Sync onboarding data into user preferences.
     *
     * @param User $user
     * @param array<string, mixed> $onboardingData
     * @return UserPreference
     */
    public function sync(User $user, array $onboardingData): UserPreference;
}
