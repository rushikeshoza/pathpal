<?php declare(strict_types=1);
// app/DTO/Frontend/WorkshopSearchCriteriaDTO.php

namespace App\DTO\Frontend;

use Illuminate\Http\Request;

/**
 * Class WorkshopSearchCriteriaDTO
 *
 * Immutable DTO for workshop search and filter criteria.
 *
 * @package App\DTO\Frontend
 */
final class WorkshopSearchCriteriaDTO
{
    /**
     * @param int $userId The ID of the authenticated user.
     * @param int|null $categoryId Filter by category ID.
     * @param int|null $coachId Filter by coach ID.
     * @param string|null $search Search term.
     * @param string $timezone User's timezone.
     * @param string|null $now Reference timestamp for "now".
     * @param int $page Current page number.
     * @param int $perPage Items per page.
     */
    public function __construct(
        public readonly ?int $userId,
        public readonly ?int $categoryId = null,
        public readonly ?int $coachId = null,
        public readonly ?string $search = null,
        public readonly string $timezone = 'UTC',
        public readonly ?string $now = null,
        public readonly int $page = 1,
        public readonly int $perPage = 10
    ) {
    }

    /**
     * Create a DTO from request data.
     *
     * @param int $userId
     * @param Request $request
     * @return self
     */
    public static function fromRequest(?int $userId, Request $request): self
    {
        return new self(
            userId: $userId,
            categoryId: $request->query('category_id') ? (int)$request->query('category_id') : null,
            coachId: $request->query('coach_id') ? (int)$request->query('coach_id') : null,
            search: $request->query('search') ?: $request->query('query'),
            timezone: $request->query('tz', 'UTC'),
            now: $request->query('now'),
            page: (int)$request->query('page', 1),
            perPage: (int)$request->query('perPage', 10)
        );
    }
}
