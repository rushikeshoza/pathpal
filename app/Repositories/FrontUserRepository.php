<?php declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;

/**
 * Class FrontUserRepository
 *
 * Repository class for interacting with the `User` model.
 *
 * @package App\Repositories
 */
class FrontUserRepository extends BaseRepository
{
    /**
     * FrontUserRepository constructor.
     *
     * @param User $model The underlying model for the repository.
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * Find user by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Find user by email verification token.
     *
     * @param string $token
     * @return User|null
     */
    public function findByEmailVerificationToken(string $token): ?User
    {
        return $this->model->where('email_verification_token', $token)->first();
    }

    /**
     * Find user by forgot password token.
     *
     * @param string $token
     * @return User|null
     */
    public function findByForgotPasswordToken(string $token): ?User
    {
        return $this->model->where('forgot_password_token', $token)->first();
    }
}
