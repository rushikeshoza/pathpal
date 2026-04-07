<?php

declare(strict_types=1);

// app/Http/Controllers/Web/LoginController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LoginRequest;
use App\DTO\Web\LoginDTO;
use App\Services\Web\LoginService;
use App\Exceptions\BlockedUserException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Class LoginController
 *
 * Handles Web App authentication requests (Individual/Workplace).
 *
 * @package App\Http\Controllers\Web
 */
class LoginController extends Controller
{
    /**
     * LoginController constructor.
     *
     * @param LoginService $loginService
     */
    public function __construct(private readonly LoginService $loginService)
    {
    }

    /**
     * Show the login form.
     *
     * @return View
     */
    public function show(): View
    {
        return view('frontend.auth.login');
    }

    /**
     * Attempt to log the user in.
     *
     * @param LoginRequest $request
     * @return RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $dto = new LoginDTO(
            email: $request->validated('email'),
            password: $request->validated('password'),
            remember: $request->boolean('remember')
        );

        try {
            if (!$this->loginService->authenticate($dto)) {
                return back()->with('error', __('validation.incorrect_pass'));
            }
        } catch (BlockedUserException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->intended(route($this->loginService->getRedirectRoute()));
    }
}
