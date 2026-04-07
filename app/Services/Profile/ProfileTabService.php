<?php declare(strict_types=1);

namespace App\Services\Profile;

use App\Models\User;
use App\Models\UserProfile;
use App\Repositories\UserProfileRepository;
use App\DTO\Profile\ProfileFieldUpdateDTO;
use Carbon\Carbon;
use Exception;

/**
 * Class ProfileTabService
 *
 * Service for managing the Profile sub-tab details.
 */
final class ProfileTabService
{
    /**
     * @param UserProfileRepository $userProfileRepository
     */
    public function __construct(
        private readonly UserProfileRepository $userProfileRepository
    ) {
    }

    /**
     * Get profile details for a user.
     *
     * @param  User  $user
     * @return UserProfile|null
     */
    public function getProfile(User $user): ?UserProfile
    {
        return $this->userProfileRepository->findByUserId($user->id);
    }

    /**
     * Update a single field in the user profile.
     *
     * @param  User                   $user
     * @param  ProfileFieldUpdateDTO  $dto
     * @return bool
     * @throws Exception
     */
    public function updateField(User $user, ProfileFieldUpdateDTO $dto): bool
    {
        $field = $dto->field;
        $value = $dto->value;

        if ($field === 'profile_name') {
            return $this->updateProfileName($user, $value);
        }

        if ($field === 'date_of_birth') {
            return $this->updateDateOfBirth($user, $value, $dto->isVisible);
        }

        $value = $this->normalizeArrayField($field, $value);

        $payload = [$field => $value];

        if ($dto->isVisible !== null) {
            $payload['show_' . $field] = $dto->isVisible;
        }

        $this->userProfileRepository->updateOrCreateByUserId($user->id, $payload);
        return true;
    }

    /**
     * @param string $field
     * @param mixed $value
     * @return mixed
     */
    private function normalizeArrayField(string $field, mixed $value): mixed
    {
        if (in_array($field, ['grief', 'spoken_languages'], true)) {
            if (is_string($value) && str_starts_with(trim($value), '[')) {
                $decoded = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $value = $decoded;
                }
            }
            if (!is_array($value)) {
                $value = $value ? [$value] : [];
            }
        }
        return $value;
    }

    /**
     * Toggle visibility of a profile field.
     *
     * @param  User    $user
     * @param  string  $field
     * @param  bool    $isVisible
     * @return bool
     */
    public function toggleVisibility(User $user, string $field, bool $isVisible): bool
    {
        $visibilityField = "show_" . $field;

        // Ensure the profile exists or is created
        $this->userProfileRepository->updateOrCreateByUserId($user->id, [
            $visibilityField => $isVisible,
        ]);

        return true;
    }

    /**
     * Update first and last name in the users table.
     *
     * @param  User   $user
     * @param  mixed  $value  Expects array ['first_name' => ..., 'last_name' => ...]
     * @return bool
     */
    private function updateProfileName(User $user, mixed $value): bool
    {
        if (!is_array($value)) {
            return false;
        }

        return $user->update([
            'first_name' => $value['first_name'] ?? $user->first_name,
            'last_name'  => $value['last_name'] ?? $user->last_name,
        ]);
    }

    /**
     * Update date of birth and birth year in UserProfile.
     *
     * @param  User   $user
     * @param  mixed  $value  Expects DD/MM/YYYY
     * @return bool
     */
    private function updateDateOfBirth(User $user, mixed $value, ?bool $isVisible = null): bool
    {
        if (!$value) {
            return false;
        }

        $dob = Carbon::createFromFormat('d/m/Y', (string) $value);
        if (!$dob) {
            return false;
        }

        $payload = [
            'date_of_birth' => $dob->format('Y-m-d'),
            'birth_year'    => $dob->year,
        ];

        if ($isVisible !== null) {
            $payload['show_age'] = $isVisible;
        }

        $this->userProfileRepository->updateOrCreateByUserId($user->id, $payload);

        return true;
    }
}
