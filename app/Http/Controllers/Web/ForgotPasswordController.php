<?php

declare(strict_types=1);
// app/Http/Controllers/Web/ForgotPasswordController.php

namespace App\Http\Controllers\Web;

use App\Contracts\ForgotPasswordInterface;
use App\Contracts\ResetPasswordInterface;
use App\DTO\Auth\ForgotPasswordDTO;
use App\DTO\Auth\ResetPasswordDTO;
use App\Http\Requests\Web\ForgotPasswordRequest;
use App\Http\Requests\Web\ResetPasswordRequest;
use App\Http\Requests\Web\ShowPasswordResetRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\JsonResponse;
use Throwable;

/**
 * Class ForgotPasswordController
 *
 * Controller for managing forgot password functionality.
 */
final class ForgotPasswordController extends FrontendBaseController
{
    /**
     * @var Session The session data store.
     */
    protected Session $session;

    /**
     * @param ForgotPasswordInterface $forgotPasswordService
     * @param ResetPasswordInterface $resetPasswordService
     * @param Session $session
     */
    public function __construct(
        protected ForgotPasswordInterface $forgotPasswordService,
        protected ResetPasswordInterface $resetPasswordService,
        Session $session
    ) {
        $this->session = $session;
        $this->moduleName = trans('user.forgot_password');
    }

    /**
     * Show the form for requesting a password reset link.
     *
     * @return View
     */
    public function showLinkRequestForm(): View
    {
        return view($this->frontendViewPrefix . 'auth.forgot-password');
    }

    /**
     * Send a reset link to the given user.
     *
     * @param ForgotPasswordRequest $request
     * @return RedirectResponse|JsonResponse
     */
    public function sendResetLinkEmail(ForgotPasswordRequest $request): RedirectResponse|JsonResponse
    {
        try {
            $dto = ForgotPasswordDTO::fromRequest($request);

            $this->forgotPasswordService->sendResetLink($dto);

            if ($request->ajax()) {
                session()->flash('success', trans('profile.password_reset_sent'));
                return response()->json([
                    'success' => true,
                    'message' => trans('profile.password_reset_sent')
                ]);
            }

            $this->session->put('reset_email', $dto->email);

            return Redirect::route($this->frontendRoutePrefix . 'check.reset.email')
                ->with('success', trans('passwords.sent'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'password.request');
        }
    }

    /**
     * Display the password reset view for the given token.
     *
     * @param ShowPasswordResetRequest $request
     * @param string                   $token
     * @return View|RedirectResponse
     */
    public function showResetForm(ShowPasswordResetRequest $request, string $token): View|RedirectResponse
    {
        $email = $request->validated('email');

        $error = $this->resetPasswordService->getPasswordResetTokenError($email, $token);

        if ($error !== null) {
            return Redirect::route($this->frontendRoutePrefix . 'password.request')
                ->with('error', $error);
        }

        return view($this->frontendViewPrefix . 'auth.reset-password', [
            'token' => $token,
            'email' => $email
        ]);
    }

    /**
     * Show the check reset email view.
     *
     * @return View
     */
    public function showCheckResetEmail(): View
    {
        $email = $this->session->get('reset_email');
        return view($this->frontendViewPrefix . 'auth.check-reset-email', compact('email'));
    }

    /**
     * Reset the given user's password.
     *
     * @param ResetPasswordRequest $request
     * @return RedirectResponse
     */
    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        try {
            $dto = ResetPasswordDTO::fromRequest($request);

            $result = $this->resetPasswordService->resetPassword($dto);

            if (!$result) {
                return Redirect::back()->with('error', trans('passwords.token'));
            }

            return Redirect::route($this->frontendRoutePrefix . 'login')
                ->with('success', trans('profile.password_updated_successfully'));
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->frontendRoutePrefix . 'password.reset.token', [
                'token' => $request->token,
                'email' => $request->email
            ]);
        }
    }
}
