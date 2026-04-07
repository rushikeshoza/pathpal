<?php declare(strict_types=1);

// app/Contracts/IAdminFrontUserKycUpdateService.php

namespace App\Contracts;

use Illuminate\Http\RedirectResponse;
use Throwable;

interface IAdminFrontUserKycUpdateService
{
    /**
     * Persist admin KYC/profile updates for a front user; rolls back on validation failure.
     *
     * @param array<string, mixed> $validated
     * @param callable(Throwable): RedirectResponse $handleThrowable
     */
    public function updateKycProfile(
        string $userUuid,
        array $validated,
        callable $handleThrowable,
        string $successRouteName,
    ): RedirectResponse;
}
