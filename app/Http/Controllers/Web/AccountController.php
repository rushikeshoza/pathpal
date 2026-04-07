<?php declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Services\Web\LoginService;
use Illuminate\Http\RedirectResponse;
use Throwable;
use App\Http\Controllers\Web\FrontendBaseController;

/**
 * Class AccountController
 *
 * Handles account actions for authenticated web users.
 */
final class AccountController extends FrontendBaseController
{
    /**
     * AccountController constructor.
     *
     * @param LoginService $loginService
     */
    public function __construct(
        private readonly LoginService $loginService
    ) {
        $this->moduleName = 'Account';
    }

    /**
     * Perform logout and redirect to login.
     *
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        try {
            $this->loginService->logout();
        } catch (Throwable $th) {
            return $this->handleControllerError($th, 'frontend.login');
        }

        return redirect()->route('frontend.login')
            ->with('success', trans('common.logout_success'));
    }
}

