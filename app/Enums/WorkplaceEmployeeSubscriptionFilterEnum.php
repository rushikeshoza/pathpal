<?php declare(strict_types=1);
// app/Enums/WorkplaceEmployeeSubscriptionFilterEnum.php

namespace App\Enums;

/**
 * Admin list filter values for workplace subscription tier on employee listing.
 */
enum WorkplaceEmployeeSubscriptionFilterEnum: string
{
    case UNASSIGNED = 'unassigned';
    case TIER_10 = 'TIER_10';
    case TIER_15 = 'TIER_15';
}
