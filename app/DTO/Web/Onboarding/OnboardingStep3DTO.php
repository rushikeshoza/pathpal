<?php
namespace App\DTO\Web\Onboarding;

/**
 * Class OnboardingStep3DTO
 *
 * Immutable DTO for Bio step of onboarding.
 *
 * @package App\DTO\Web\Onboarding
 */
readonly class OnboardingStep3DTO
{
    /**
     * @param  ?string  $bioHeadline
     * @param  ?string  $bio
     * @param  ?string  $morningMotivation
     * @param  ?string  $futurePlans
     */
    public function __construct(
        public ?string $bioHeadline = null,
        public ?string $bio = null,
        public ?string $morningMotivation = null,
        public ?string $futurePlans = null,
    ) {}

    /**
     * Create instance from array.
     *
     * @param  array<string, mixed>  $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bioHeadline: $data['bio_headline'] ?? null,
            bio: $data['bio'] ?? null,
            morningMotivation: $data['morning_motivation'] ?? null,
            futurePlans: $data['future_plans'] ?? null,
        );
    }

    /**
     * Convert to array for persistence.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'bio_headline' => $this->bioHeadline,
            'bio' => $this->bio,
            'morning_motivation' => $this->morningMotivation,
            'future_plans' => $this->futurePlans,
        ];
    }
}
