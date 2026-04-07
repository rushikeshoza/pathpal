<?php

declare(strict_types=1);

// app/DTO/Profile/ProfileBioDTO.php

namespace App\DTO\Profile;

/**
 * Class ProfileBioDTO
 *
 * Immutable DTO for Profile Bio data.
 */
readonly class ProfileBioDTO
{
    /**
     * @param string|null $headline
     * @param string|null $profileParagraph
     * @param string|null $motivation
     * @param string|null $futureGoals
     */
    public function __construct(
        public ?string $headline,
        public ?string $profileParagraph,
        public ?string $motivation,
        public ?string $futureGoals
    ) {
    }

    /**
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            headline: isset($data['headline']) ? trim($data['headline']) : null,
            profileParagraph: isset($data['profile_paragraph']) ? trim($data['profile_paragraph']) : null,
            motivation: isset($data['motivation']) ? trim($data['motivation']) : null,
            futureGoals: isset($data['future_goals']) ? trim($data['future_goals']) : null
        );
    }
}
