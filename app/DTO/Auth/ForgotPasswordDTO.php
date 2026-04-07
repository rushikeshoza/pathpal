<?php

namespace App\DTO\Auth;

use Illuminate\Http\Request;

/**
 * Class ForgotPasswordDTO
 *
 * Data Transfer Object for forgot password requests.
 */
final class ForgotPasswordDTO
{
    /**
     * @param string $email
     */
    public function __construct(
        public readonly string $email,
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
        ];
    }
}
