<?php declare(strict_types=1);

// app/Services/UserPreferenceService.php

namespace App\Services;

use App\Contracts\IUserPreferenceRepository;
use App\Contracts\IUserPreferenceService;
use App\Models\User;
use App\Models\UserPreference;
use App\DTO\UserPreference\UserPreferenceDTO;

/**
 * Class UserPreferenceService
 *
 * @package App\Services
 */
class UserPreferenceService implements IUserPreferenceService
{
    /**
     * @param IUserPreferenceRepository $repository
     */
    public function __construct(
        private IUserPreferenceRepository $repository
    ) {
    }

    /**
     * @param User $user
     * @param array<string, mixed> $onboardingData
     * @return UserPreference
     */
    public function sync(User $user, array $onboardingData): UserPreference
    {
        $mappedData = $this->mapOnboardingData($onboardingData);
        $preference = $this->repository->findByUserId($user->id);

        if (!$preference) {
            $mappedData = array_merge($this->getDefaults(), $mappedData);
        } else {
            $mappedData = array_filter($mappedData, fn($val) => $val !== null);
        }

        $dto = UserPreferenceDTO::fromArray($mappedData);

        return $this->repository->updateOrCreateByUserId($user->id, $dto);
    }

    private function mapOnboardingData(array $data): array
    {
        $schemaMap = [
            'gender_preference' => 'interested_in_gender',
            'relationship_type' => 'relationship_type',
            'ethnicity'         => 'ethnicity',
            'religion'          => 'religion',
            'education_level'   => 'education_level',
            'show_grief'        => 'match_grief',
            'children'          => 'children',
            'pets'              => 'pets',
        ];

        $mapped = [];

        foreach ($schemaMap as $inputKey => $dbKey) {
            if (array_key_exists($inputKey, $data)) {
                $value = $data[$inputKey];

                if (in_array($inputKey, ['show_grief', 'children', 'pets'], true) && $value !== null) {
                    $value = (bool) $value;
                }

                $mapped[$dbKey] = $value;
            }
        }

        return $mapped;
    }

    /**
     * @return array<string, mixed>
     */
    private function getDefaults(): array
    {
        return [
            'min_age'         => 18,
            'max_age'         => 99,
            'max_distance_km' => 100,
            'match_grief'     => true,
            'children'        => null,
            'pets'            => null,
        ];
    }
}
