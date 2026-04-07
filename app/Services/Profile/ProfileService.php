<?php

declare(strict_types=1);

namespace App\Services\Profile;

use App\DTO\Notification\EmailDTO;
use App\DTO\Profile\AccountInfoDTO;
use App\Contracts\IProfileRepository;
use App\Contracts\IProfileService;
use App\Models\User;
use App\Services\EmailTemplateService;
use App\Services\Notification\EmailNotificationDispatchService;
use App\Contracts\IUserPhotoPresignedUrlService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Class ProfileService
 *
 * Service for profile management business logic.
 */
final class ProfileService implements IProfileService
{
    /**
     * @param IProfileRepository $profileRepository
     * @param EmailNotificationDispatchService $emailNotificationDispatchService
     * @param EmailTemplateService $emailTemplateService
     * @param IUserPhotoPresignedUrlService $photoPresignedUrlService
     */
    public function __construct(
        private readonly IProfileRepository $profileRepository,
        private readonly EmailNotificationDispatchService $emailNotificationDispatchService,
        private readonly EmailTemplateService $emailTemplateService,
        private readonly IUserPhotoPresignedUrlService $photoPresignedUrlService
    ) {
    }

    /**
     * Get account info for the current user.
     *
     * @param User $user
     * @return AccountInfoDTO
     */
    public function getAccountInfo(User $user): AccountInfoDTO
    {
        return new AccountInfoDTO(
            email: $user->email,
            mobileNumber: $user->profile?->mobile_number,
            mobileCountryCode: $user->profile?->mobile_country_code,
            isAnonymous: (bool) $user->is_anonymous
        );
    }

    /**
     * Update anonymity status.
     *
     * @param User $user
     * @param bool $isAnonymous
     * @return bool
     */
    public function toggleAnonymity(User $user, bool $isAnonymous): bool
    {
        return $this->profileRepository->updateUser($user->id, [
            'is_anonymous' => $isAnonymous,
        ]);
    }

    /**
     * Update email for individual user (verification flow).
     *
     * @param User   $user
     * @param string $newEmail
     * @return bool Returns true if verification email sent, false if no change.
     */
    public function initiateEmailUpdate(User $user, string $newEmail): bool
    {
        if ($user->email == $newEmail) {
            return false;
        }

        $token = Str::random(60);
        $updated = $this->profileRepository->updateUser($user->id, [
            'pending_email' => $newEmail,
            'email_verification_token' => $token,
            'email_verification_expires_at' => now()->addHours(24),
            'email_verification_sent_at' => now(),
        ]);

        if (!$updated) {
            return false;
        }

        $this->sendEmailChangeVerification($newEmail, $token);

        return true;
    }

    /**
     * Send email change verification link to the new address.
     *
     * @param string $newEmail
     * @param string $token
     * @return void
     */
    private function sendEmailChangeVerification(string $newEmail, string $token): void
    {
        $href = route('frontend.profile.verify.email', [
            'token' => $token,
        ]);

        $template = $this->emailTemplateService->findByEmailType('front_user_verification');

        $subject = $template?->subject ?? trans('profile.email_verification_subject');
        $body = $template?->body ?? trans('profile.email_verification_body');

        $content = view('frontend.emails.front-email-body', [
            'content' => strtr($body, ['{{href}}' => $href])
        ])->render();

        $emailDTO = new EmailDTO(
            [$newEmail],
            $subject,
            $content
        );
        $this->emailNotificationDispatchService->send($emailDTO);
    }

    /**
     * Update phone number.
     *
     * @param User   $user
     * @param string $mobileNumber
     * @param string $countryCode
     * @return bool
     */
    public function updatePhone(
        User $user,
        string $mobileNumber,
        string $countryCode
    ): bool {
        if ($user->profile?->mobile_number === $mobileNumber
            && $user->profile?->mobile_country_code === $countryCode
        ) {
            return false;
        }

        $this->profileRepository->updateOrCreateProfile($user->id, [
            'mobile_number' => $mobileNumber,
            'mobile_country_code' => $countryCode,
        ]);

        return true;
    }

    /**
     * Get blocked users.
     *
     * @param User $user
     * @return LengthAwarePaginator
     */
    public function getBlockedUsers(User $user): LengthAwarePaginator
    {
        $paginator = $this->profileRepository->getBlockedUsers($user->id);

        $users = collect($paginator->items())->map(fn ($block) => $block->blockedUser);
        $this->photoPresignedUrlService->appendToUsers($users);

        return $paginator;
    }

    /**
     * Unblock user.
     *
     * @param User $user
     * @param int  $blockedUserId
     * @return bool
     */
    public function unblockUser(User $user, int $blockedUserId): bool
    {
        return $this->profileRepository->unblockUser($user->id, $blockedUserId);
    }

    /**
     * Complete the email update process by changing the email address.
     *
     * @param User   $user
     * @param string $newEmail
     * @return bool
     */
    public function completeEmailUpdate(User $user): bool
    {
        $pending = $user->pending_email;
        if ($pending === null || $pending === '') {
            return false;
        }

        return $this->profileRepository->updateUser($user->id, [
            'email' => $pending,
            'pending_email' => null,
            'email_verified_at' => now(),
            'email_verification_token' => null,
            'email_verification_expires_at' => null,
            'email_verification_sent_at' => null,
        ]);
    }
}
