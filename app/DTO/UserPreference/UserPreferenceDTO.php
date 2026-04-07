<?php declare(strict_types=1);

namespace App\DTO\UserPreference;

/**
 * Class UserPreferenceDTO
 *
 * Data Transfer Object for User Preference.
 *
 * @package App\DTO\UserPreference
 */
readonly class UserPreferenceDTO
{
    public ?string $interestedInGender;
    public ?string $relationshipType;
    public ?int $minAge;
    public ?int $maxAge;
    public ?int $maxDistanceKm;
    public ?bool $matchGrief;
    public ?string $ethnicity;
    public ?string $religion;
    public ?string $educationLevel;
    public ?bool $children;
    public ?bool $pets;
     /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data)
    {
        $stringProps = [
            'interested_in_gender' => 'interestedInGender',
            'relationship_type'    => 'relationshipType',
            'ethnicity'            => 'ethnicity',
            'religion'             => 'religion',
            'education_level'      => 'educationLevel',
        ];

        foreach ($stringProps as $key => $prop) {
            $this->{$prop} = isset($data[$key]) ? (string) $data[$key] : null;
        }

        $intProps = [
            'min_age'         => 'minAge',
            'max_age'         => 'maxAge',
            'max_distance_km' => 'maxDistanceKm',
        ];

        foreach ($intProps as $key => $prop) {
            $this->{$prop} = isset($data[$key]) ? (int) $data[$key] : null;
        }

        $boolProps = [
            'match_grief' => 'matchGrief',
            'children'    => 'children',
            'pets'        => 'pets',
        ];

        foreach ($boolProps as $key => $prop) {
            if (array_key_exists($key, $data) && $data[$key] !== null) {
                $this->{$prop} = (bool) $data[$key];
            } else {
                $this->{$prop} = null;
            }
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    /**
     * Convert DTO to array, omitting strictly null values unless explicitly required.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'interested_in_gender' => $this->interestedInGender,
            'relationship_type'    => $this->relationshipType,
            'min_age'              => $this->minAge,
            'max_age'              => $this->maxAge,
            'max_distance_km'      => $this->maxDistanceKm,
            'match_grief'          => $this->matchGrief,
            'ethnicity'            => $this->ethnicity,
            'religion'             => $this->religion,
            'education_level'      => $this->educationLevel,
            'children'             => $this->children,
            'pets'                 => $this->pets,
        ], fn($val) => $val !== null);
    }
}
