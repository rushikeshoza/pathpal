<?php declare(strict_types=1);

// app/Services/Auth/RememberMePrefillCookieService.php

namespace App\Services\Auth;

use App\Contracts\IRememberMePrefillCookieService;
use Illuminate\Support\Facades\Cookie;

final class RememberMePrefillCookieService implements IRememberMePrefillCookieService
{
    private const COOKIE_EMAIL = 'remember_email';
    private const COOKIE_PASSWORD = 'remember_password';
    private const COOKIE_UI_PREFERENCE = 'remember_ui_preference';

    /**
     * @inheritDoc
     */
    public function sync(string $scope, string $email, string $password, bool $remember): void
    {
        $duration = $this->rememberDurationMinutes();
        $prefix = $this->cookiePrefix($scope);

        if ($remember) {
            Cookie::queue($prefix . self::COOKIE_EMAIL, $email, $duration);
            Cookie::queue($prefix . self::COOKIE_PASSWORD, $password, $duration);
            Cookie::queue($prefix . self::COOKIE_UI_PREFERENCE, 'true', $duration);
            return;
        }

        Cookie::queue(Cookie::forget($prefix . self::COOKIE_EMAIL));
        Cookie::queue(Cookie::forget($prefix . self::COOKIE_PASSWORD));
        Cookie::queue(Cookie::forget($prefix . self::COOKIE_UI_PREFERENCE));
    }

    /**
     * @return int minutes
     */
    private function rememberDurationMinutes(): int
    {
        $duration = (int) config('auth.remember_me_duration', 43200);

        return $duration > 0 ? $duration : 43200;
    }

    /**
     * @param string $scope
     * @return string
     */
    private function cookiePrefix(string $scope): string
    {
        return $scope === 'admin' ? 'admin_' : '';
    }
}

