<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Auth\LoginRequest;
use App\Contracts\LoginServiceInterface;
use App\Contracts\LogoutServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Class LoginController
 *
 * Controller for managing admin login and logout functionality.
 */
class LoginController extends AdminBaseController
{
    /**
     * @var LoginServiceInterface $adminLoginService The service for handling admin login operations.
     */
    protected $adminLoginService;

    /**
     * @var LogoutServiceInterface $adminLogoutServiceService The service for handling admin logout operations.
     */
    protected $adminLogoutServiceService;

    /**
     * LoginController constructor.
     *
     * @param LoginServiceInterface $adminLoginService The service for handling admin login operations.
     * @param LogoutServiceInterface $adminLogoutServiceService The service for handling admin logout operations.
     */
    public function __construct(
        LoginServiceInterface $adminLoginService,
        LogoutServiceInterface $adminLogoutServiceService
    ) {
        $this->adminLoginService = $adminLoginService;
        $this->adminLogoutServiceService = $adminLogoutServiceService;
    }

    /**
     * Display the login form.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return view($this->adminViewPrefix . 'auth.login');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Handle the admin login request.
     *
     * @param LoginRequest $loginRequest The request containing the validated login data.
     *
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws ValidationException
     */
    public function login(LoginRequest $loginRequest)
    {
        try {
            $credentials = $loginRequest->only('email', 'password');
            $remember = $loginRequest->has('remember');

            if ($this->adminLoginService->login($credentials, $remember)) {
                // Authentication successful
                return redirect()->route($this->adminViewPrefix . 'dashboard');
            }

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
            // Authentication failed
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "login");
        }
    }

    /**
     * Handle the admin logout request.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        try {
            $this->adminLogoutServiceService->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route($this->adminViewPrefix . 'login');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }
}
