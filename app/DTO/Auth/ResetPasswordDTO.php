<?php

namespace App\DTO\Auth;

use Illuminate\Http\Request;

/**
 * Class ResetPasswordDTO
 *
 * Data Transfer Object for reset password requests.
 */
final class ResetPasswordDTO
{
    /**
     * @param string $email
     * @param string $token
     * @param string $password
     * @param string $passwordConfirmation
     */
    public function __construct(
        public readonly string $email,
        public readonly string $token,
        public readonly string $password,
        public readonly string $passwordConfirmation,
    ) {}

    /**
     * Create a DTO from a request.
     *
     * @param Request $request
     * @return self
     */
    public static function fromRequest(Request $request): self
    {
        return new self(
            email: $request->validated('email'),
            token: $request->validated('token'),
            password: $request->validated('password'),
            passwordConfirmation: $request->validated('password_confirmation'),
        );
    }

    /**
     * Convert the DTO to an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'token' => $this->token,
            'password' => $this->password,
            'password_confirmation' => $this->passwordConfirmation,
        ];
    }
}
