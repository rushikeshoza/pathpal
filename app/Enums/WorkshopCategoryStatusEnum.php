<?php declare(strict_types=1);

namespace App\Enums;

/**
 * Allowed workshop category statuses.
 */
enum WorkshopCategoryStatusEnum: string
{
    case ACTIVE = 'ACTIVE';
    case INACTIVE = 'INACTIVE';
}

