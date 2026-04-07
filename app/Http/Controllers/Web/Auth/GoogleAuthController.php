<?php

declare(strict_types=1);

// app/Http/Controllers/Web/Auth/GoogleAuthController.php

namespace App\Http\Controllers\Web\Auth;

use App\Enums\UserTypeEnum;
use App\Http\Controllers\Web\FrontendBaseController;
use App\Services\Auth\GoogleSignupService;
use App\Services\Auth\GoogleLoginService;
use App\Services\Web\LoginService;
use App\Exceptions\BlockedUserException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Laravel\Socialite\Contracts\Factory as SocialiteFactory;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Illuminate\Contracts\Session\Session;
use Illuminate\Auth\AuthManager;
use Throwable;

/**
 * Class GoogleAuthController
 *
 * Handles Google OAuth authentication flow.
 *
 * @package App\Http\Controllers\Web\Auth
 */
final class GoogleAuthController extends FrontendBaseController
{
    private const SESSION_USER_TYPE_LOGIN = 'login';

    /**
     * @param Session             $session
     * @param AuthManager         $auth
     * @param SocialiteFactory    $socialiteFactory
     * @param GoogleSignupService $googleSignupService
     * @param GoogleLoginService  $googleLoginService
     * @param LoginService        $loginService
     */
    public function __construct(
        private readonly Session $session,
        private readonly AuthManager $auth,
        private readonly SocialiteFactory $socialiteFactory,
        private readonly GoogleSignupService $googleSignupService,
        private readonly GoogleLoginService $googleLoginService,
        private readonly LoginService $loginService
    ) {
        $this->moduleName = trans('user.module_name');
    }

    /**
     * Redirect the user to the Google authentication page.
     *
     * @param string $userType
     * @return RedirectResponse
     */
    public function redirect(string $userType): RedirectResponse
    {
        $normalized = strtolower($userType);
        if ($normalized === self::SESSION_USER_TYPE_LOGIN) {
            $this->session->put('signup_user_type', self::SESSION_USER_TYPE_LOGIN);
            return $this->socialiteFactory->driver(config('services.google.driver'))->redirect();
        }

        $enum = UserTypeEnum::tryFrom($normalized);
        if ($enum === null) {
            abort(404);
        }

        $this->session->put('signup_user_type', $enum->value);
        return $this->socialiteFactory->driver(config('services.google.driver'))->redirect();
    }

    /**
     * Handle the Google authentication callback.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = $this->socialiteFactory->driver(config('services.google.driver'))->user();
            $userType = $this->session->get('signup_user_type', UserTypeEnum::INDIVIDUAL->value);

            if (strtolower((string) $userType) === self::SESSION_USER_TYPE_LOGIN) {
                return $this->handleGoogleLogin($googleUser);
            }

            $user = $this->googleSignupService->signup($googleUser, $userType);
            $this->auth->guard('web')->login($user);

            $msg = trans('common.create_successfully', [
                'module' => strtolower(trans('user.general_name')),
            ]);

            app('logging')->logInfo(msg: $msg, data: [
                'user_id' => $user->getKey(),
                'account_type' => $user->account_type,
            ]);

            return Redirect::route($this->frontendRoutePrefix . 'kyc.info')->with('success', $msg);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . "login");
        }
    }

    /**
     * Handle Google login logic.
     *
     * @param SocialiteUser $googleUser
     * @return RedirectResponse
     */
    private function handleGoogleLogin(SocialiteUser $googleUser): RedirectResponse
    {
        try {
            $this->googleLoginService->login($googleUser);
            return Redirect::route($this->loginService->getRedirectRoute());
        } catch (BlockedUserException $th) {
            return Redirect::route($this->frontendRoutePrefix . "login")->with('error', $th->getMessage());
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . "login");
        }
    }
}
