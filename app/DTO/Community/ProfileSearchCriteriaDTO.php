<?php declare(strict_types=1);
// app/DTO/Community/ProfileSearchCriteriaDTO.php

namespace App\DTO\Community;

use App\Http\Requests\Community\SearchProfileRequest;
use App\Models\User;

/**
 * Class ProfileSearchCriteriaDTO
 *
 * Data Transfer Object (DTO) for suggested profile search criteria.
 */
class ProfileSearchCriteriaDTO
{
    /**
     * Create a new ProfileSearchCriteriaDTO instance.
     *
     * @param int $userId The ID of the authenticated user.
     * @param string|null $interestedInGender The gender the user is interested in.
     * @param string|null $relationshipType The type of relationship the user is seeking.
     * @param string|null $search Optional search term.
     * @param int $perPage Number of items to return per page.
     */
    public function __construct(
        public int $userId,
        public ?string $interestedInGender = null,
        public ?string $relationshipType = null,
        public ?string $search = null,
        public int $perPage = 12
    ) {
    }

    /**
     * Create a new ProfileSearchCriteriaDTO instance from the authenticated user and request.
     *
     * @param User $user The authenticated user model.
     * @param SearchProfileRequest $request The search profile request.
     * @param int $perPage Number of items to return per page.
     *
     * @return self The created ProfileSearchCriteriaDTO instance.
     */
    public static function fromRequest(User $user, SearchProfileRequest $request, int $perPage = 12): self
    {
        // Ensure preference is loaded to access gender and relationship type
        $user->loadMissing('preference');

        return new self(
            userId: $user->id,
            interestedInGender: $user->preference?->interested_in_gender,
            relationshipType: $user->preference?->relationship_type,
            search: $request->get('query'),
            perPage: $perPage
        );
    }
}
