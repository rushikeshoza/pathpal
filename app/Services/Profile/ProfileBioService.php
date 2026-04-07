<?php

declare(strict_types=1);

// app/Services/Profile/ProfileBioService.php

namespace App\Services\Profile;

use App\Contracts\IProfileBioService;
use App\DTO\Profile\ProfileBioDTO;
use App\Models\User;
use App\Repositories\UserProfileRepository;
use Throwable;

/**
 * Class ProfileBioService
 */
final class ProfileBioService implements IProfileBioService
{
    /**
     * @param UserProfileRepository $userProfileRepository
     */
    public function __construct(
        private readonly UserProfileRepository $userProfileRepository
    ) {
    }

    /**
     * Update user bio.
     *
     * @param  User           $user
     * @param  ProfileBioDTO  $dto
     * @return bool
     */
    public function updateBio(User $user, ProfileBioDTO $dto): bool
    {
        try {
            $payload = [
                'bio_headline'       => $dto->headline,
                'bio'                => $dto->profileParagraph,
                'morning_motivation' => $dto->motivation,
                'future_plans'       => $dto->futureGoals,
            ];

            $this->userProfileRepository->updateOrCreateByUserId($user->id, $payload);

            return true;
        } catch (Throwable) {
            return false;
        }
    }
}
