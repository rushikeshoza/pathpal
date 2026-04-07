<?php declare(strict_types=1);
// app/DTO/Workshop/WorkshopListingDTO.php

namespace App\DTO\Workshop;

/**
 * Class WorkshopListingDTO
 *
 * Immutable DTO for workshop listing results.
 *
 * @package App\DTO\Workshop
 */
final class WorkshopListingDTO
{
    /**
     * @param array $groups Workshops grouped by date with counts.
     * @param int|null $nextPage The next page number.
     * @param bool $hasMore Whether there are more items to load.
     * @param int $freeWorkshopCredits Remaining free workshop credits for the user.
     */
    public function __construct(
        public readonly array $groups,
        public readonly ?int $nextPage,
        public readonly bool $hasMore,
        public readonly int $freeWorkshopCredits = 0
    ) {
    }
}
