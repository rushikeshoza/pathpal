<?php declare(strict_types=1);

namespace App\DTO\Profile;

/**
 * Class AccountInfoDTO
 *
 * Immutable DTO for Account Info data.
 */
final class AccountInfoDTO
{
    /**
     * @param string|null $email
     * @param string|null $mobileNumber
     * @param string|null $mobileCountryCode
     * @param bool|null   $isAnonymous
     */
    public function __construct(
        public readonly ?string $email = null,
        public readonly ?string $mobileNumber = null,
        public readonly ?string $mobileCountryCode = null,
        public readonly ?bool $isAnonymous = null
    ) {
    }

    /**
     * Create DTO from request or array.
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'] ?? null,
            mobileNumber: $data['mobile_number'] ?? null,
            mobileCountryCode: $data['mobile_country_code'] ?? null,
            isAnonymous: isset($data['is_anonymous']) ? (bool) $data['is_anonymous'] : null
        );
    }

    /**
     * Convert DTO to array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'email' => $this->email,
            'mobile_number' => $this->mobileNumber,
            'mobile_country_code' => $this->mobileCountryCode,
            'is_anonymous' => $this->isAnonymous,
        ], fn($value) => $value !== null);
    }
}
