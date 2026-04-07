<?php

declare(strict_types=1);

namespace App\Services\Web;

use App\Contracts\ResetPasswordInterface;
use App\DTO\Auth\ResetPasswordDTO;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Class ResetPasswordService
 *
 * Service for handling reset password requests.
 */
class ResetPasswordService implements ResetPasswordInterface
{
    /**
     * @param UserRepository $userRepository
     */
    public function __construct(
        protected UserRepository $userRepository
    ) {
    }

    /**
     * Return a translated error message if the token is invalid; null if valid.
     *
     * @param string|null $email
     * @param string      $token
     * @return string|null
     */
    public function getPasswordResetTokenError(?string $email, string $token): ?string
    {
        if ($email === null || $email === '') {
            return trans('passwords.user');
        }

        $user = $this->userRepository->findByEmail($email);
        if ($user === null) {
            return trans('passwords.user');
        }

        $tokenInvalid = $user->forgot_password_token !== $token
            || $user->forgot_password_expires_at === null
            || now()->greaterThan($user->forgot_password_expires_at);

        return $tokenInvalid ? trans('passwords.token') : null;
    }

    /**
     * Reset the password based on the provided DTO.
     *
     * @param ResetPasswordDTO $resetPasswordDTO
     * @return bool
     */
    public function resetPassword(ResetPasswordDTO $resetPasswordDTO): bool
    {
        $user = $this->userRepository->findByEmail($resetPasswordDTO->email);

        if (!$user || $user->forgot_password_token !== $resetPasswordDTO->token) {
            return false;
        }

        if ($user->forgot_password_expires_at === null || now()->greaterThan($user->forgot_password_expires_at)) {
            return false;
        }

        return $this->userRepository->updateByUuid($user->uuid, [
            'password' => Hash::make($resetPasswordDTO->password),
            'forgot_password_token' => null,
            'forgot_password_expires_at' => null,
            'forgot_password_sent_at' => null,
            'remember_token' => Str::random(60),
        ]);
    }
}
