<?php declare(strict_types=1);

namespace App\Contracts;

use App\DTO\Web\LoginDTO;

/**
 * Interface FrontLoginInterface
 *
 * Interface for Web Authentication logic.
 *
 * @package App\Contracts
 */
interface FrontLoginInterface
{
    /**
     * Authenticate a user based on the provided credentials.
     *
     * @param LoginDTO $dto
     * @return bool
     */
    public function authenticate(LoginDTO $dto): bool;

    /**
     * Determine the redirect route for an authenticated user.
     *
     * @return string Route name
     */
    public function getRedirectRoute(): string;

    /**
     * Invalidate the current session and logout the user.
     *
     * @return void
     */
    public function logout(): void;
}
