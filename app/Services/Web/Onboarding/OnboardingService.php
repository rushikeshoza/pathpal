<?php

declare(strict_types=1);

// app/Services/Web/Onboarding/OnboardingService.php

namespace App\Services\Web\Onboarding;

use App\Contracts\IUserPreferenceService;
use App\Repositories\UserProfileRepository;
use App\Repositories\UserPhotoRepository;
use App\Services\FileUploadService;
use App\DTO\File\FileUploadDTO;
use App\DTO\Web\Onboarding\OnboardingStep1DTO;
use App\DTO\Web\Onboarding\OnboardingStep2DTO;
use App\DTO\Web\Onboarding\OnboardingStep3DTO;
use App\DTO\Web\Onboarding\OnboardingStep4DTO;
use App\DTO\Web\Onboarding\PhotoUploadDTO;
use App\Models\UserProfile;
use App\Models\User;
use App\Models\UserPhoto;
use App\Enums\ComplianceStatusEnum;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class OnboardingService
 *
 * Handles logic for the Connection Profile onboarding flow.
 *
 * @package App\Services\Web\Onboarding
 */
class OnboardingService
{
    /**
     * OnboardingService constructor.
     *
     * @param  UserProfileRepository  $profileRepository
     * @param  UserPhotoRepository    $photoRepository
     * @param  FileUploadService      $fileUploadService
     */
    public function __construct(
        private UserProfileRepository $profileRepository,
        private UserPhotoRepository $photoRepository,
        private FileUploadService $fileUploadService,
        private IUserPreferenceService $userPreferenceService
    ) {
    }



    /**
     * Save Step 1 profile data and update user onboarding status.
     *
     * @param  User                 $user
     * @param  OnboardingStep1DTO   $dto
     * @return UserProfile
     */
    public function saveStep1(User $user, OnboardingStep1DTO $dto): UserProfile
    {
        $profile = $this->profileRepository->updateOrCreateByUserId($user->id, $dto->toArray());

        $this->updateComplianceStatus($user, ComplianceStatusEnum::ON_BOARD_STEP_2);

        $this->userPreferenceService->sync($user, $dto->toArray());

        return $profile;
    }

    /**
     * Save Step 2 profile data and update user onboarding status.
     *
     * @param  User                 $user
     * @param  OnboardingStep2DTO   $dto
     * @return UserProfile
     */
    public function saveStep2(User $user, OnboardingStep2DTO $dto): UserProfile
    {
        $profile = $this->profileRepository->updateOrCreateByUserId($user->id, $dto->toArray());

        $this->updateComplianceStatus($user, ComplianceStatusEnum::ON_BOARD_STEP_3, [
            ComplianceStatusEnum::ON_BOARD_STEP_1->value,
            ComplianceStatusEnum::ON_BOARD_STEP_2->value,
        ]);

        $this->userPreferenceService->sync($user, $dto->toArray());

        return $profile;
    }

    /**
     * Get the user's current profile or a fresh instance.
     *
     * @param  User  $user
     * @return UserProfile|null
     */
    public function getProfile(User $user): ?UserProfile
    {
        return $this->profileRepository->findByUserId($user->id);
    }

    /**
     * Save Step 3 (Bio) profile data and update user onboarding status to 3.1.
     *
     * @param  User                 $user
     * @param  OnboardingStep3DTO   $dto
     * @return UserProfile
     */
    public function saveStep3(User $user, OnboardingStep3DTO $dto): UserProfile
    {
        $profile = $this->profileRepository->updateOrCreateByUserId($user->id, $dto->toArray());

        $this->updateComplianceStatus($user, ComplianceStatusEnum::ON_BOARD_STEP_3_1, [
            ComplianceStatusEnum::ON_BOARD_STEP_1->value,
            ComplianceStatusEnum::ON_BOARD_STEP_2->value,
            ComplianceStatusEnum::ON_BOARD_STEP_3->value,
            ComplianceStatusEnum::KYC_DONE->value,
        ]);

        return $profile;
    }

    /**
     * Save user photo.
     *
     * @param  User            $user
     * @param  PhotoUploadDTO  $dto
     * @return UserPhoto
     */
    public function savePhoto(User $user, PhotoUploadDTO $dto): UserPhoto
    {
        $path = $this->fileUploadService->upload(new FileUploadDTO(
            fileData: $dto->file,
            storageEngine: 's3',
            filePath: 'user-photos/' . $user->uuid
        ));

        // If no avatar is set, make this the avatar (first photo logic)
        $isProfilePicture = ($dto->position === 1) || empty($user->avatar);
        if ($isProfilePicture) {
            $user->update(['avatar' => $path]);
        }

        return $this->photoRepository->updateOrCreate([
            'user_id' => $user->id,
            'position' => $dto->position,
        ], [
            'name' => $dto->file->getClientOriginalName(),
            'path' => $path,
            'is_profile_picture' => $isProfilePicture,
        ]);
    }

    /**
     * Delete user photo by position.
     *
     * @param  User  $user
     * @param  int   $position
     * @return bool
     */
    public function deletePhoto(User $user, int $position): bool
    {
        $photo = $this->photoRepository->findByUserIdAndPosition($user->id, $position);
        if ($photo) {
            // Delete from S3
            $this->photoRepository->deleteByUserIdAndPosition($user->id, $position);
            return true;
        }
        return false;
    }

    /**
     * Get all photos for a user with temporary URLs.
     *
     * @param  User  $user
     * @return Collection
     */
    public function getPhotos(User $user): Collection
    {
        $photos = $this->photoRepository->getByUserId($user->id);

        $photos->each(function ($photo) {
            $photo->temporary_url = $this->fileUploadService->getTemporaryUrl('s3', $photo->path);
        });

        return $photos;
    }

    /**
     * Get available photo slot positions (1-6).
     *
     * @param  User  $user
     * @return array<int>
     */
    public function getAvailableSlots(User $user): array
    {
        $uploadedPositions = $this->photoRepository->getByUserId($user->id)->pluck('position')->toArray();
        $allSlots = range(1, 6);

        return array_values(array_diff($allSlots, $uploadedPositions));
    }

    /**
     * Skip Step 3 (Photos) and move to Step 4.
     *
     * @param  User  $user
     * @return bool
     */
    public function skipStep3Photos(User $user): bool
    {
        return $user->update([
            'compliance_status' => ComplianceStatusEnum::ON_BOARD_STEP_4->value,
        ]);
    }

    /**
     * Get temporary URL for a file.
     *
     * @param  string  $disk
     * @param  string  $path
     * @return string|null
     */
    public function getTemporaryUrl(string $disk, string $path): ?string
    {
        return $this->fileUploadService->getTemporaryUrl($disk, $path);
    }

    /**
     * Save Step 4 profile data and mark onboarding as complete.
     *
     * @param  User                 $user
     * @param  OnboardingStep4DTO   $dto
     * @return UserProfile
     */
    public function saveStep4(User $user, OnboardingStep4DTO $dto): UserProfile
    {
        $profile = $this->profileRepository->updateOrCreateByUserId($user->id, $dto->toArray());

        $this->updateComplianceStatus($user, ComplianceStatusEnum::ON_BOARD_COMPLETED);

        $this->userPreferenceService->sync($user, $dto->toArray());

        return $profile;
    }

    /**
     * Helper to safely update compliance status to reduce SRP violations inside generic save steps.
     *
     * @param User $user
     * @param ComplianceStatusEnum $targetStatus
     * @param array<string> $validCurrentStatuses
     */
    private function updateComplianceStatus(
        User $user,
        ComplianceStatusEnum $targetStatus,
        array $validCurrentStatuses = []
    ): void {
        if (empty($validCurrentStatuses)) {
            if ($user->compliance_status !== $targetStatus->value) {
                $user->update(['compliance_status' => $targetStatus->value]);
            }
            return;
        }

        if (in_array($user->compliance_status, $validCurrentStatuses, true)) {
            $user->update(['compliance_status' => $targetStatus->value]);
        }
    }
}
