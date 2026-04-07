<?php declare(strict_types=1);

// app/Services/AdminLoginService.php

namespace App\Services;

use App\Contracts\LoginServiceInterface;
use App\Contracts\IRememberMePrefillCookieService;
use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Auth;

/**
 * Class AdminLoginService
 *
 * This class provides services for authenticating admin users.
 *
 * @package App\Services
 */
class AdminLoginService implements LoginServiceInterface
{
    public function __construct(private readonly IRememberMePrefillCookieService $rememberMePrefillCookieService)
    {
    }

    /**
     * Attempt to log in the admin user with the provided credentials.
     *
     * @param array $credentials
     * @param bool $remember
     * @return bool
     */
    public function login(array $credentials, bool $remember): bool
    {
        $guard = Auth::guard(AdminEnum::GuardName->value);
        if (! $guard->attempt($credentials, $remember)) {
            return false;
        }

        $this->rememberMePrefillCookieService->sync(
            scope: 'admin',
            email: (string) ($credentials['email'] ?? ''),
            password: (string) ($credentials['password'] ?? ''),
            remember: $remember,
        );

        return true;
    }
}
