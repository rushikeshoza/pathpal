<?php

declare(strict_types=1);

// app/Services/UserService.php

namespace App\Services;

use App\DTO\Notification\EmailDTO;
use App\Exceptions\EmailTemplateNotFoundException;
use App\Repositories\UserRepository;
use App\Contracts\WorkplaceEmployeeRepository;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Services\Notification\EmailNotificationDispatchService;
use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;

/**
 * Class UserService
 *
 * Service class for managing users, including retrieval, creation, updating, and deletion.
 *
 * @package App\Services
 */
class UserService
{
    /**
     * UserService constructor.
     *
     * @param UserRepository                   $userRepository
     * @param EmailNotificationDispatchService $emailNotificationDispatchService
     * @param EmailTemplateService           $emailTemplateService
     * @param WorkplaceEmployeeRepository      $workplaceEmployeeRepository
     */
    public function __construct(
        protected UserRepository $userRepository,
        protected EmailNotificationDispatchService $emailNotificationDispatchService,
        protected EmailTemplateService $emailTemplateService,
        protected WorkplaceEmployeeRepository $workplaceEmployeeRepository
    ) {
    }

    /**
     * Get the query builder for users.
     *
     * @return Builder
     */
    public function getUsersQuery(): Builder
    {
        return $this->userRepository->query();
    }

    /**
     * Find an user by their UUID.
     *
     * @param string $userUuid The UUID of the user.
     *
     * @return Model|null The user model or null if not found.
     */
    public function findByUserUuid(string $userUuid): ?Model
    {
        return $this->userRepository->findByUuid($userUuid);
    }

    /**
     * Create a new user.
     *
     * @param array $userData The data for creating the user.
     *
     * @return Model The created user model.
     */
    public function createUser(array $userData): Model
    {
        $userData['email_verification_token'] = Str::random(60);
        $userData['email_verification_expires_at'] = now()->addHours(24);

        $user = $this->userRepository->create($userData);

        if (isset($userData['account_type'])
            && strtoupper($userData['account_type']) === strtoupper(UserTypeEnum::WORKPLACE->value)
            && isset($userData['workplace_id'])
        ) {
            $this->workplaceEmployeeRepository->linkActiveRosterEmailToUser(
                (int) $userData['workplace_id'],
                (string) $user->email,
                (int) $user->id
            );
        }

        $this->sendConfirmationEmail($user);

        return $user;
    }

    /**
     * Update an existing user.
     *
     * @param string $userUuid The UUID of the user to be updated.
     * @param array  $userData The data for updating the user.
     *
     * @return bool True on successful update, false otherwise.
     */
    public function updateUser(string $userUuid, array $userData): bool
    {
        return $this->userRepository->updateByUuid($userUuid, $userData);
    }

    /**
     * Delete an user by UUID.
     *
     * @param string $userUuid The UUID of the user to be deleted.
     *
     * @return bool True on successful deletion, false otherwise.
     */
    public function deleteUser(string $userUuid): bool
    {
        return $this->userRepository->deleteByUuid($userUuid);
    }

    /**
     * Send a confirmation email to the user.
     *
     * @param Model $user The user model.
     *
     * @return void
     */
    public function sendConfirmationEmail(Model $user): void
    {
        $href = route('frontend.email.verify', ['token' => $user->email_verification_token]);

        $template = $this->emailTemplateService->findByEmailType('front_user_verification');

        if (!$template) {
            throw new EmailTemplateNotFoundException(trans('common.email_template_not_found'));
        }

        $content = view('frontend.emails.front-email-body', [
            'content' => strtr($template->body, ['{{href}}' => $href])
        ])->render();

        $emailDTO = new EmailDTO(
            [$user->email],
            $template->subject,
            $content,
        );
        $this->emailNotificationDispatchService->send($emailDTO);

        $this->userRepository->updateByUuid($user->uuid, [
            'email_verification_sent_at' => now(),
        ]);
    }

    /**
     * Resend the verification email to the user.
     *
     * @param string $email The user's email.
     *
     * @return void
     */
    public function resendVerificationEmail(string $email): void
    {
        $user = $this->userRepository->findByEmail($email);

        if ($user) {
            $user->email_verification_token = Str::random(60);
            $user->email_verification_expires_at = now()->addHours(24);
            $user->save();

            $this->sendConfirmationEmail($user);
        }
    }

    /**
     * Verify the user's email token.
     *
     * @param string $token
     *
     * @return Model|bool|string User if verified, 'expired' if expired, false if invalid.
     */
    public function verifyEmailToken(string $token): Model|bool|string
    {
        $user = $this->userRepository->findByEmailVerificationToken($token);

        if (!$user) {
            return false;
        }

        if ($user->email_verification_expires_at === null
            || now()->greaterThan($user->email_verification_expires_at)
        ) {
            return 'expired';
        }

        $this->userRepository->updateByUuid($user->uuid, [
            'email_verified_at' => now(),
            'email_verification_token' => null,
            'email_verification_expires_at' => null,
            'email_verification_sent_at' => null,
            'status' => UserStatusEnum::ACTIVE->value,
        ]);

        return $user;
    }
}
