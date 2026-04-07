<?php

namespace App\Services;

use App\Contracts\LogoutServiceInterface;
use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Auth;

/**
 * Class AdminLogoutService
 *
 * This class provides services for logging out admin users.
 *
 * @package App\Services
 */
class AdminLogoutService implements LogoutServiceInterface
{
    /**
     * Log out the authenticated admin user.
     *
     * @return void
     */
    public function logout()
    {
        Auth::guard(AdminEnum::GuardName->value)->logout();
    }
}
