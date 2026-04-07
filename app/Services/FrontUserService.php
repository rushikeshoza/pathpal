<?php declare(strict_types=1);

namespace App\Services;

use App\DTO\Notification\EmailDTO;
use App\Exceptions\EmailTemplateNotFoundException;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Services\Notification\EmailNotificationDispatchService;
use App\Enums\UserStatusEnum;
use App\Enums\UserTypeEnum;
use App\Services\EmailTemplateService;
use App\Repositories\UserRepository;

/**
 * Class FrontUserService
 *
 * Service class for managing users, including retrieval, creation, updating, and deletion.
 *
 * @package App\Services
 */
class FrontUserService
{
    /**
     * @var UserRepository The repository for interacting with user data.
     */
    protected $userRepository;

    /**
     * @var EmailNotificationDispatchService The service for handling email notification dispatch.
     */
    protected $emailNotificationDispatchService;

    /**
     * @var EmailTemplateService The service for handling email template.
     */
    protected $emailTemplateService;

    /**
     * UserRepository constructor.
     *
     * @param userRepository $userRepository The repository for interacting with user data.
     * @param EmailNotificationDispatchService $emailNotificationDispatchService The service for
     * handling email notification dispatch.
     * @param EmailTemplateService $emailTemplateService The service for handling email template.
     */
    public function __construct(
        UserRepository $userRepository,
        EmailNotificationDispatchService $emailNotificationDispatchService,
        EmailTemplateService $emailTemplateService
    ) {
        $this->userRepository = $userRepository;
        $this->emailNotificationDispatchService = $emailNotificationDispatchService;
        $this->emailTemplateService = $emailTemplateService;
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
     * Admin listing query for registered (individual) users, with required relations loaded.
     *
     * @return Builder
     */
    public function getFrontUsersQuery(): Builder
    {
        return $this->userRepository->query()
            ->whereRaw('UPPER(account_type) = ?', [strtoupper(UserTypeEnum::INDIVIDUAL->value)])
            ->with(['profile.country', 'profile.state', 'profile.city', 'subscription']);
    }

    /**
     * Build the filtered front-users listing/export query (single source of truth).
     *
     * @param array<string, mixed> $filters
     * @return Builder
     */
    public function getFilteredFrontUsersQuery(array $filters): Builder
    {
        $userType = $filters['user_type'] ?? null;
        if (is_string($userType) && $userType !== '') {
            $query = $this->getFrontUsersQuery()
                ->whereRaw('UPPER(account_type) = ?', [strtoupper($userType)]);
        } else {
            $query = $this->getFrontUsersQuery();
        }

        $subscriptionStatus = $filters['subscription_status'] ?? null;
        if (is_string($subscriptionStatus) && $subscriptionStatus !== '') {
            $query->whereHas('subscription', function ($q) use ($subscriptionStatus): void {
                $q->where('status', $subscriptionStatus);
            });
        }

        $countryUuid = $filters['country'] ?? null;
        if (is_string($countryUuid) && $countryUuid !== '') {
            $query->where(function ($q) use ($countryUuid): void {
                $q->whereHas('profile.country', function ($profileCountryQ) use ($countryUuid): void {
                    $profileCountryQ->where('uuid', $countryUuid);
                })->orWhereHas('profile.city.state.country', function ($nestedCountryQ) use ($countryUuid): void {
                    $nestedCountryQ->where('uuid', $countryUuid);
                });
            });
        }

        $stateUuid = $filters['state'] ?? null;
        if (is_string($stateUuid) && $stateUuid !== '') {
            $query->where(function ($q) use ($stateUuid): void {
                $q->whereHas('profile.state', function ($profileStateQ) use ($stateUuid): void {
                    $profileStateQ->where('uuid', $stateUuid);
                })->orWhereHas('profile.city.state', function ($nestedStateQ) use ($stateUuid): void {
                    $nestedStateQ->where('uuid', $stateUuid);
                });
            });
        }

        $cityUuid = $filters['city'] ?? null;
        if (is_string($cityUuid) && $cityUuid !== '') {
            $query->whereHas('profile.city', function ($q) use ($cityUuid): void {
                $q->where('uuid', $cityUuid);
            });
        }

        $registeredFrom = $filters['registered_from'] ?? null;
        if (is_string($registeredFrom) && $registeredFrom !== '') {
            $query->whereDate('created_at', '>=', $registeredFrom);
        }

        $registeredTo = $filters['registered_to'] ?? null;
        if (is_string($registeredTo) && $registeredTo !== '') {
            $query->whereDate('created_at', '<=', $registeredTo);
        }

        return $query;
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
     * Update a front user's status by UUID.
     *
     * @param string $userUuid
     * @param UserStatusEnum $status
     * @return bool
     */
    public function updateUserStatus(string $userUuid, UserStatusEnum $status): bool
    {
        return $this->userRepository->updateByUuid($userUuid, [
            'status' => $status->value,
        ]);
    }

    /**
     * Toggle a front user's suspended status.
     *
     * Returns the new status after the toggle.
     *
     * @param string $userUuid
     * @return UserStatusEnum|null
     */
    public function toggleUserSuspension(string $userUuid): ?UserStatusEnum
    {
        $user = $this->findByUserUuid($userUuid);
        if (! $user) {
            return null;
        }

        $currentStatus = (string) ($user->status ?? '');
        $target = $currentStatus === UserStatusEnum::SUSPENDED->value
            ? UserStatusEnum::ACTIVE
            : UserStatusEnum::SUSPENDED;

        $updated = $this->updateUserStatus($userUuid, $target);

        return $updated ? $target : null;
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
            'content' => strtr($template->body, ['{{href}}'=>$href])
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

        if (now()->greaterThan($user->email_verification_expires_at)) {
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
