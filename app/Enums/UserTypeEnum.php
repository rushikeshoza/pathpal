<?php

declare(strict_types=1);

// app/Enums/UserTypeEnum.php

namespace App\Enums;

/**
 * Enum UserTypeEnum
 *
 * Defines the user account types available in the system.
 *
 * @package App\Enums
 */
enum UserTypeEnum: string
{
    /**
     * Workplace user type.
     */
    case WORKPLACE = 'workplace';

    /**
     * Individual user type.
     */
    case INDIVIDUAL = 'individual';
}
