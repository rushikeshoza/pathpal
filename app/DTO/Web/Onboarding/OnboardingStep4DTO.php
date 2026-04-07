<?php declare(strict_types=1);

namespace App\DTO\Web\Onboarding;

/**
 * Class OnboardingStep4DTO
 *
 * Data Transfer Object for Step 4 of Connection Profile onboarding.
 *
 * @package App\DTO\Web\Onboarding
 */
readonly class OnboardingStep4DTO
{
    /**
     * @param  string  $sexuality
     * @param  string  $genderPreference
     * @param  string  $relationshipType
     * @param  bool    $showSexuality
     */
    public function __construct(
        public string $sexuality,
        public string $genderPreference,
        public string $relationshipType,
        public bool $showSexuality = true,
    ) {}

    /**
     * Create DTO from array data.
     *
     * @param  array<string, mixed>  $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            sexuality: $data['sexuality'],
            genderPreference: $data['gender_preference'],
            relationshipType: $data['relationship_type'],
            showSexuality: isset($data['show_sexuality']) ? (bool)$data['show_sexuality'] : true,
        );
    }

    /**
     * Convert DTO to array for model persistence.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'sexuality'         => $this->sexuality,
            'gender_preference' => $this->genderPreference,
            'relationship_type' => $this->relationshipType,
            'show_sexuality'    => $this->showSexuality,
        ];
    }
}
