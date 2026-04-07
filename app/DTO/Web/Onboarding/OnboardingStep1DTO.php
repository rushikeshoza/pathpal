<?php
namespace App\DTO\Web\Onboarding;

/**
 * Class OnboardingStep1DTO
 *
 * Data Transfer Object for Step 1 of Connection Profile onboarding.
 *
 * @package App\DTO\Web\Onboarding
 */
readonly class OnboardingStep1DTO
{
    /**
     * @param  string  $gender
     * @param  string|null  $ethnicity
     * @param  string|null  $religion
     * @param  string|null  $occupation
     * @param  array<string, string|null>  $appearance  ['hair_color' => ?, 'eye_color' => ?]
     * @param  array<string, mixed>        $lifestyle   ['education_level' => ?, 'spoken_languages' => ?,
     *                                                  'children' => ?, 'pets' => ?]
     * @param  array<string, bool>         $settings    ['show_gender' => ?, 'show_ethnicity' => ?]
     */
    public function __construct(
        public string $gender,
        public ?string $ethnicity = null,
        public ?string $religion = null,
        public ?string $occupation = null,
        public array $appearance = [],
        public array $lifestyle = [],
        public array $settings = [],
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
            gender: $data['gender'],
            ethnicity: $data['ethnicity'] ?? null,
            religion: $data['religion'] ?? null,
            occupation: $data['occupation'] ?? null,
            appearance: [
                'hair_color' => $data['hair_color'] ?? null,
                'eye_color' => $data['eye_color'] ?? null,
            ],
            lifestyle: [
                'education_level' => $data['education_level'] ?? null,
                'spoken_languages' => $data['spoken_languages'] ?? null,
                'children' => isset($data['children']) ? (bool)$data['children'] : null,
                'pets' => isset($data['pets']) ? (bool)$data['pets'] : null,
            ],
            settings: [
                'show_gender' => (bool)($data['show_gender'] ?? true),
                'show_ethnicity' => (bool)($data['show_ethnicity'] ?? true),
            ],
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
            'gender'           => $this->gender,
            'ethnicity'        => $this->ethnicity,
            'religion'         => $this->religion,
            'occupation'       => $this->occupation,
            'hair_color'       => $this->appearance['hair_color'] ?? null,
            'eye_color'        => $this->appearance['eye_color'] ?? null,
            'education_level'  => $this->lifestyle['education_level'] ?? null,
            'spoken_languages' => $this->lifestyle['spoken_languages'] ?? null,
            'children'         => $this->lifestyle['children'] ?? null,
            'pets'             => $this->lifestyle['pets'] ?? null,
            'show_gender'      => $this->settings['show_gender'] ?? true,
            'show_ethnicity'   => $this->settings['show_ethnicity'] ?? true,
        ];
    }
}

