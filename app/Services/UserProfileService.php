<?php declare(strict_types=1);
// app/Services/UserProfileService.php

namespace App\Services;

use App\Repositories\UserProfileRepository;
use App\DTO\Frontend\KycInfoDTO;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Enums\ComplianceStatusEnum;
use App\Models\UserProfile;

/**
 * Class UserProfileService
 *
 * Service class for managing user profiles and KYC info.
 *
 * @package App\Services
 */
class UserProfileService
{
    /**
     * UserProfileService constructor.
     *
     * @param  UserProfileRepository  $userProfileRepository
     */
    public function __construct(
        protected UserProfileRepository $userProfileRepository
    ) {}
    /**
     * Save KYC information for a user.
     *
     * @param  User        $user
     * @param  KycInfoDTO  $dto
     * @return bool
     * @throws Exception
     */
    public function saveKycInfo(User $user, KycInfoDTO $dto): bool
    {
        try {
            $data = $dto->toArray();
            $data['user_id'] = $user->id;

            $data['date_of_birth'] = Carbon::createFromFormat('d/m/Y', $dto->dateOfBirth)->format('Y-m-d');
            $data['birth_year'] = Carbon::parse($data['date_of_birth'])->year;

            $profile = $this->userProfileRepository->findByUserId($user->id);

            if ($profile) {
                return $this->userProfileRepository->update($profile->id, $data);
            }

            return $this->userProfileRepository->create($data) !== null;
        } catch (Exception $e) {
            Log::error('Error saving KYC info: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get remaining trial days for a user.
     *
     * @param  User  $user
     * @return int
     */
    public function getRemainingTrialDays(User $user): int
    {
        $trialDays = (int) config('app.trial_days');
        $createdAt = $user->created_at;
        $now = now();

        $diff = $now->diffInDays($createdAt);
        $remaining = $trialDays - (int) $diff;

        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * Get user profile by user id.
     *
     * @param  int  $userid
     * @return UserProfile|null
     */
    public function getUserProfile(int $userid): ?UserProfile
    {
        return $this->userProfileRepository->findByUserId($userid);
    }
}
