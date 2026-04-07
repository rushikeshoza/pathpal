<?php declare(strict_types=1);

namespace App\DTO\Web\Onboarding;

/**
 * Class OnboardingStep2DTO
 *
 * Data Transfer Object for Step 2 of Connection Profile onboarding.
 *
 * @package App\DTO\Web\Onboarding
 */
readonly class OnboardingStep2DTO
{
    /**
     * @param  array<int, string>  $grief
     * @param  bool                $showGrief
     */
    public function __construct(
        public array $grief,
        public bool $showGrief = true,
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
            grief: $data['grief'] ?? [],
            showGrief: (bool)($data['show_grief'] ?? true),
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
            'grief' => $this->grief,
            'show_grief' => $this->showGrief,
        ];
    }
}
