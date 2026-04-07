<?php

namespace App\Http\Controllers\Admin;

use App\DTO\AdminForgotPasswordDTO;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Services\AdminForgotPasswordService;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Class ForgotPasswordController
 *
 * Controller for managing admin forgot password functionality.
 */
class ForgotPasswordController extends AdminBaseController
{
    /**
     * @var AdminForgotPasswordService $forgotPasswordService The service for handling admin forgot password operations.
     */
    private $forgotPasswordService;

    /**
     * ForgotPasswordController constructor.
     *
     * @param AdminForgotPasswordService $forgotPasswordService
     *                          The service for handling admin forgot password operations.
     */
    public function __construct(AdminForgotPasswordService $forgotPasswordService)
    {
        $this->forgotPasswordService = $forgotPasswordService;
    }

    /**
     * Display the forgot password form.
     *
     * @return mixed json, view or redirection
     */
    public function index(): mixed
    {
        try {
            return view($this->adminViewPrefix . 'auth.forgot-password');
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }

    /**
     * Handle the forgot password request.
     *
     * @param ForgotPasswordRequest $request The HTTP request.
     *
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws ValidationException
     */
    public function forgot(ForgotPasswordRequest $request)
    {
        try {
            // Validate request data here as needed
            $data = $request->validated();

            $forgotPasswordDTO = new AdminForgotPasswordDTO(
                $data['email']
            );

            $resetLinkSent = $this->forgotPasswordService->sendResetLink($forgotPasswordDTO);

            if ($resetLinkSent) {
                return redirect()->route('admin.login');
            }

            throw ValidationException::withMessages([
                'email' => trans('passwords.reset_password.failed_reset_link'),
            ]);
        } catch (Throwable $th) {
            return $this->handleControllerError($th, $this->adminRoutePrefix . "dashboard");
        }
    }
}
