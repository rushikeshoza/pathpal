<?php

namespace App\Enums;

// Define an enum called UserStatusEnum in the App\Enums namespace
enum UserStatusEnum: string
{
    // Enum case for ACTIVE status
    case ACTIVE = 'ACTIVE';

    // Enum case for INACTIVE status
    case INACTIVE = 'INACTIVE';

    // Enum case for SUSPENDED status
    case SUSPENDED = 'SUSPENDED';
    
}
