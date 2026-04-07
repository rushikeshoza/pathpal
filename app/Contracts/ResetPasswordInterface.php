<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\Auth\ResetPasswordDTO;

/**
 * Interface ResetPasswordInterface
 *
 * Represents a contract for reset password services.
 */
interface ResetPasswordInterface
{
    /**
     * Return a translated error message if the reset token is invalid; null if valid.
     *
     * @param string|null $email
     * @param string      $token
     * @return string|null
     */
    public function getPasswordResetTokenError(?string $email, string $token): ?string;

    /**
     * Reset the password based on the provided DTO.
     *
     * @param ResetPasswordDTO $resetPasswordDTO
     * @return bool
     */
    public function resetPassword(ResetPasswordDTO $resetPasswordDTO): bool;
}
