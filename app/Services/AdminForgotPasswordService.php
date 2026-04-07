<?php

namespace App\Services;

use App\DTO\AdminForgotPasswordDTO;
use Illuminate\Support\Facades\Password;

/**
 * Class AdminForgotPasswordService
 *
 * This class provides services for sending reset links for forgotten passwords for admin users.
 *
 * @package App\Services
 */
class AdminForgotPasswordService
{
    /**
     * Send a password reset link to the specified email.
     *
     * @param AdminForgotPasswordDTO $forgotPasswordDTO
     * @return bool
     */
    public function sendResetLink(AdminForgotPasswordDTO $forgotPasswordDTO): bool
    {
        // Use the password broker defined in config/auth.php
        $broker = 'admins';

        // Send a password reset link
        $response = Password::broker($broker)->sendResetLink(
            ['email' => $forgotPasswordDTO->email]
        );

        // Check if the reset link was sent successfully
        return $response === Password::RESET_LINK_SENT;
    }
}
