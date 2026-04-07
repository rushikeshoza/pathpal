<?php

namespace App\Contracts;

use App\DTO\Auth\ForgotPasswordDTO;

/**
 * Interface ForgotPasswordInterface
 *
 * Represents a contract for forgot password services.
 */
interface ForgotPasswordInterface
{
    /**
     * Send a password reset link to the specified email.
     *
     * @param ForgotPasswordDTO $forgotPasswordDTO
     * @return bool
     */
    public function sendResetLink(ForgotPasswordDTO $forgotPasswordDTO): bool;
}
