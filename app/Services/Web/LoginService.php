<?php declare(strict_types=1);

namespace App\Services\Web;

use App\Contracts\FrontLoginInterface;
use App\DTO\Web\LoginDTO;
use App\Enums\ComplianceStatusEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Auth\AuthManager;
use Illuminate\Contracts\Session\Session;
use App\Exceptions\BlockedUserException;
use App\Enums\SubscriptionStatusEnum;
use App\Contracts\IRememberMePrefillCookieService;

/**
 * Class LoginService
 *
 * Implements authentication and routing logic for Web App.
 *
 * @package App\Services\Web
 */
class LoginService implements FrontLoginInterface
{
    /**
     * @var AuthManager The security manager.
     */
    protected AuthManager $auth;

    /**
     * @var Session The session data store.
     */
    protected Session $session;

    private readonly IRememberMePrefillCookieService $rememberMePrefillCookieService;

    /**
     * LoginService constructor.
     *
     * @param AuthManager $auth
     * @param Session     $session
     */
    public function __construct(
        AuthManager $auth,
        Session $session,
        IRememberMePrefillCookieService $rememberMePrefillCookieService
    ) {
        $this->auth = $auth;
        $this->session = $session;
        $this->rememberMePrefillCookieService = $rememberMePrefillCookieService;
    }

    /**
     * Authenticate a user based on the provided credentials.
     *
     * @param LoginDTO $dto
     * @return bool
     * @throws BlockedUserException
     */
    public function authenticate(LoginDTO $dto): bool
    {
        $credentials = [
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        $guard = $this->auth->guard('web');

        if (!$guard->attempt($credentials, $dto->remember)) {
            return false;
        }

        $guard->logoutOtherDevices($dto->password);

        $this->rememberMePrefillCookieService->sync(
            scope: '',
            email: $dto->email,
            password: $dto->password,
            remember: (bool) $dto->remember,
        );

        $user = $guard->user();

        if ($user->status === UserStatusEnum::INACTIVE->value) {
            $this->logout();
            session()->flash('unverified_email', $user->email);
            throw new BlockedUserException(
                trans('validation.verification_pending', [
                    'attribute' => "javascript:document.getElementById('resendForm').submit();"
                ])
            );
        }

        if ($user->status === UserStatusEnum::SUSPENDED->value) {
            $this->logout();
            throw new BlockedUserException(
                trans('validation.blocked', ['attribute' => route('frontend.help.center')]));
        }

        return true;
    }

    /**
     * Determine the redirect route for an authenticated user.
     *
     * @return string
     */
    public function getRedirectRoute(): string
    {
        $user = $this->auth->guard('web')->user();

        if (!$user) {
            return 'frontend.login';
        }

        $user = $user->load('subscription');

        $currentStatus = (string) $user->compliance_status;

        return match ($currentStatus) {
            ComplianceStatusEnum::KYC_PENDING->value    => 'frontend.kyc.info',
            ComplianceStatusEnum::KYC_DONE->value       => 'frontend.path.selection',
            ComplianceStatusEnum::ON_BOARD_STEP_1->value => 'frontend.onboarding.step1',
            ComplianceStatusEnum::ON_BOARD_STEP_2->value => 'frontend.onboarding.step2',
            ComplianceStatusEnum::ON_BOARD_STEP_3->value => 'frontend.onboarding.step3',
            ComplianceStatusEnum::ON_BOARD_STEP_3_1->value => 'frontend.onboarding.profile.photos',
            ComplianceStatusEnum::ON_BOARD_STEP_4->value => 'frontend.onboarding.get.started',
            ComplianceStatusEnum::ON_BOARD_COMPLETED->value => $this->handleCompletedOnboarding($user),
            default                                    => 'frontend.dashboard',
        };
    }

    /**
     * @param \App\Models\User $user
     * @return string
     */
    private function handleCompletedOnboarding(\App\Models\User $user): string
    {
        $isSubscriptionActive = $user->subscription?->status === SubscriptionStatusEnum::ACTIVE->value;

        return $isSubscriptionActive ? 'frontend.dashboard' : 'frontend.subscription.info';
    }

    /**
     * Invalidate the current session and logout the user.
     *
     * @return void
     */
    public function logout(): void
    {
        $this->auth->guard('web')->logout();
        $this->session->flush();
        $this->session->regenerateToken();
    }
}
