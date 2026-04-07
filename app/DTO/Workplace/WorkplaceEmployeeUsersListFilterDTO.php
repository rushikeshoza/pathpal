<?php declare(strict_types=1);
// app/DTO/Workplace/WorkplaceEmployeeUsersListFilterDTO.php

namespace App\DTO\Workplace;

/**
 * Validated filters for the workplace employee users admin DataTable.
 */
readonly class WorkplaceEmployeeUsersListFilterDTO
{
    /**
     * @param int|null $workplaceId Active workplace id or null for all workplaces.
     * @param string|null $subscriptionFilterValue Backed value of
     *     WorkplaceEmployeeSubscriptionFilterEnum, or null for any tier.
     * @see \App\Enums\WorkplaceEmployeeSubscriptionFilterEnum
     */
    public function __construct(
        public ?int $workplaceId,
        public ?string $subscriptionFilterValue,
    ) {
    }
}
