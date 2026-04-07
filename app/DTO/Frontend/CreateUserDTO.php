<?php

declare(strict_types=1);

namespace App\DTO\Frontend;

use App\Http\Requests\User\UserCreateRequest;

/**
 * Class CreateUserDTO
 *
 * Data Transfer Object (DTO) for creating a new user.
 */
class CreateUserDTO
{
    /**
     * Create a new CreateUserDTO instance.
     *
     * @param string   $firstName   The first name of the user.
     * @param string   $lastName    The last name of the user.
     * @param string   $email       The email of the user.
     * @param string   $password    The password of the user.
     * @param string   $accountType The account type of the user.
     * @param int|null $workplaceId The workplace ID of the user.
     * @param bool     $isAnonymous Whether the user is anonymous to co-workers.
     */
    public function __construct(
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly string $email,
        public readonly string $password,
        public readonly string $accountType,
        public readonly ?int $workplaceId = null,
        public readonly bool $isAnonymous = true,
    ) {
    }

    /**
     * Create a new CreateUserDTO instance from a UserCreateRequest.
     *
     * @param UserCreateRequest $request  The request containing the validated data for creating a new user.
     * @param string            $userType The type of user to create.
     *
     * @return self The created CreateUserDTO instance.
     */
    public static function fromRequest(UserCreateRequest $request, string $userType): self
    {
        $data = $request->validated();

        return new self(
            firstName: $data['first_name'],
            lastName: $data['last_name'],
            email: $data['email'],
            password: $data['password'],
            accountType: strtoupper($userType),
            workplaceId: isset($data['workplace_id']) ? (int) $data['workplace_id'] : null,
            isAnonymous: (bool) ($data['is_anonymous'] ?? true),
        );
    }

    /**
     * Convert the CreateUserDTO instance to an array (includes secrets — use only for persistence).
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'first_name'   => $this->firstName,
            'last_name'    => $this->lastName,
            'email'        => $this->email,
            'password'     => $this->password,
            'account_type' => $this->accountType,
            'workplace_id' => $this->workplaceId,
            'is_anonymous' => $this->isAnonymous,
        ];
    }

    /**
     * Safe fields for structured logging (excludes password).
     *
     * @return array<string, mixed>
     */
    public function toSafeLogArray(): array
    {
        return [
            'first_name'   => $this->firstName,
            'last_name'    => $this->lastName,
            'email'        => $this->email,
            'account_type' => $this->accountType,
            'workplace_id' => $this->workplaceId,
            'is_anonymous' => $this->isAnonymous,
        ];
    }
}
