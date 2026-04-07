<?php

namespace App\DTO;

/**
 * Class AdminForgotPasswordDTO
 *
 * Data Transfer Object (DTO) for handling admin forgot password requests.
 */
class AdminForgotPasswordDTO
{
    /**
     * @var string $email The email address associated with the admin account.
     */
    public string $email;

    /**
     * AdminForgotPasswordDTO constructor.
     *
     * @param string $email The email address associated with the admin account.
     */
    public function __construct(string $email)
    {
        $this->email = $email;
    }
}
