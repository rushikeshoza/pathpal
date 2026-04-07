<?php

declare(strict_types=1);

// app/Http/Controllers/Web/UserController.php

namespace App\Http\Controllers\Web;

use App\Enums\UserTypeEnum;
use App\Http\Requests\User\UserCreateRequest;
use App\Http\Requests\User\ResendVerificationEmailRequest;
use Illuminate\Support\Facades\DB as FacadesDB;
use App\DTO\Frontend\CreateUserDTO;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Services\Web\LoginService;
use App\Services\Workplace\WorkplaceService;
use Illuminate\Contracts\Session\Session;
use Illuminate\Auth\AuthManager;
use Throwable;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserController
 *
 * Controller for managing user registration and basic email verification actions.
 *
 * @package App\Http\Controllers\Web
 */
class UserController extends FrontendBaseController
{
    /**
     * UserController constructor.
     *
     * @param Session          $session
     * @param AuthManager      $auth
     * @param UserService      $userService
     * @param LoginService     $loginService
     * @param WorkplaceService $workplaceService
     */
    public function __construct(
        protected Session $session,
        protected AuthManager $auth,
        protected UserService $userService,
        protected LoginService $loginService,
        protected WorkplaceService $workplaceService
    ) {
        $this->moduleName = trans('user.module_name');
    }

    /**
     * Show the form for creating a new user.
     *
     * @param string $userType
     * @return View|RedirectResponse
     */
    public function create(string $userType): View|RedirectResponse
    {
        try {
            if (!UserTypeEnum::tryFrom($userType)) {
                abort(404);
            }

            $view = match ($userType) {
                UserTypeEnum::WORKPLACE->value => 'user.create.workplace',
                UserTypeEnum::INDIVIDUAL->value => 'user.create.individual',
                default => abort(404),
            };

            $workplaces = [];
            if ($userType === UserTypeEnum::WORKPLACE->value) {
                $workplaces = $this->workplaceService->getAllActiveWorkplaces();
            }

            return view($this->frontendViewPrefix . $view, compact('userType', 'workplaces'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . "home");
        }
    }

    /**
     * Store a newly created user in storage.
     *
     * @param string            $userType
     * @param UserCreateRequest $request
     * @return RedirectResponse
     */
    public function store(string $userType, UserCreateRequest $request): RedirectResponse
    {
        FacadesDB::beginTransaction();
        try {
            $dto = CreateUserDTO::fromRequest($request, $userType);

            $this->userService->createUser($dto->toArray());

            FacadesDB::commit();

            $msg = trans('common.account_created');

            app('logging')->logInfo(msg: $msg, data: $dto->toSafeLogArray());

            $this->session->put('registered_email', $dto->email);
            $this->session->put('user_type', $userType);

            return Redirect::route($this->frontendRoutePrefix . 'confirm.email')->with('success', $msg);
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->frontendRoutePrefix . "signup", $userType);
        }
    }

    /**
     * Show the confirmation sent page.
     *
     * @return View|RedirectResponse
     */
    public function showConfirmationSentPage(): View|RedirectResponse
    {
        try {
            $email = $this->session->get('registered_email') ?? request()->email;
            $userType = $this->session->get('user_type');

            return view($this->frontendViewPrefix . 'user.create.confirmation-sent', compact('email', 'userType'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . "signup");
        }
    }

    /**
     * Resend the verification email.
     *
     * @param ResendVerificationEmailRequest $request
     * @return RedirectResponse
     */
    public function emailVerificationResend(ResendVerificationEmailRequest $request): RedirectResponse
    {
        try {
            $email = $this->session->get('registered_email') ?? $request->validated('email');
            $userType = $this->session->get('user_type');
            if (!$email) {
                return Redirect::route($this->frontendRoutePrefix . 'signup', $userType)
                    ->with('error', trans('common.something_went_wrong'));
            }

            $this->userService->resendVerificationEmail($email);

            return Redirect::back()->with('success', trans('common.sent_successfully', [
                'attribute' => 'Confirmation Email'
            ]));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . "confirm.email");
        }
    }

    /**
     * Verify the user's email.
     *
     * @param Request $request
     * @param string  $token
     * @return RedirectResponse
     */
    public function emailVerify(Request $request, string $token): RedirectResponse
    {
        try {
            $status = $this->userService->verifyEmailToken($token);
            return $this->getVerificationRedirect($status);
        } catch (Throwable $th) {
            $redirectRoute = $this->auth->guard('web')->check()
                ? $this->frontendRoutePrefix . 'dashboard'
                : $this->frontendRoutePrefix . 'login';
            return $this->handleControllerError($th, $redirectRoute);
        }
    }

    /**
     * Get the redirect response based on verification status.
     *
     * @param Model|bool|string $status
     * @return RedirectResponse
     */
    private function getVerificationRedirect(Model|bool|string $status): RedirectResponse
    {
        if ($status === 'expired') {
            return Redirect::route($this->frontendRoutePrefix . 'login')
                ->with('error', trans('user.verification_link_expired'));
        }

        if ($status === false) {
            return Redirect::route($this->frontendRoutePrefix . 'login')
                ->with('error', trans('user.verification_failed'));
        }

        /** @var \App\Models\User $user */
        $user = $status;
        $this->auth->guard('web')->login($user);

        return Redirect::route($this->frontendRoutePrefix . 'kyc.info')
            ->with('success', trans('user.email_verified_successfully'));
    }
}
