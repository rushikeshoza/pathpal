<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Services\AdminResetPasswordService;
use App\Http\Requests\Auth\ResetPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Throwable;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\View\View;

/**
 * Class ResetPasswordController
 *
 * Controller for managing admin password reset functionality.
 */
class ResetPasswordController extends AdminBaseController
{
    /**
     * @var AdminResetPasswordService $adminResetPasswordService
     *                      The service for handling admin password reset operations.
     */
    private $adminResetPasswordService;

    /**
     * ResetPasswordController constructor.
     *
     * @param AdminResetPasswordService $adminResetPasswordService
     *                      The service for handling admin password reset operations.
     */
    public function __construct(AdminResetPasswordService $adminResetPasswordService)
    {
        $this->adminResetPasswordService = $adminResetPasswordService;
    }

    /**
     * Display the password reset form.
     *
     * @param Request $request The HTTP request.
     * @param string $token The password reset token.
     *
     * @return View|RedirectResponse
     *
     * @throws ValidationException
     */
    public function index(Request $request, $token): View|RedirectResponse
    {
        try {
            $credentials = $request->only('email', 'token');
            $credentials['token'] = $token;

            $checkToken = $this->adminResetPasswordService->checkTokenExpired($credentials, $token);

            if ($checkToken) {
                throw ValidationException::withMessages([
                    'email' => $checkToken,
                ]);
            }

            // If the token is valid, not expired, and not used, display the password reset form
            return view(
                $this->adminViewPrefix . 'auth.reset-password',
                ['token' => $token, 'email' => $request->email]
            );
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Handle the admin password reset request.
     *
     * @param ResetPasswordRequest $resetPasswordRequest The request containing the validated data for password reset.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(ResetPasswordRequest $resetPasswordRequest)
    {
        FacadesDB::beginTransaction();
        try {
            $status = $this->adminResetPasswordService->resetPassword($resetPasswordRequest);

            FacadesDB::commit();

            $msg = 'Password Reset' . __($status);

            app('logging')->logInfo(msg: $msg, data: $resetPasswordRequest);

            return $status == Password::PASSWORD_RESET
                ? redirect()->route($this->adminViewPrefix . 'login')->with('status', $msg)
                : back()->withErrors(['email' => [__($status)]]);
        } catch (Throwable $th) {
            FacadesDB::rollBack();
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }
}
