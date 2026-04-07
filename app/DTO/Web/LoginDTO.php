<?php declare(strict_types=1);

namespace App\DTO\Web;

/**
 * Class LoginDTO
 *
 * Data Transfer Object for Login credentials.
 *
 * @package App\DTO\Web
 */
readonly class LoginDTO
{
    /**
     * LoginDTO constructor.
     *
     * @param string $email
     * @param string $password
     * @param bool   $remember
     */
    public function __construct(
        public string $email,
        public string $password,
        public bool $remember = false,
    ) {
    }
}
