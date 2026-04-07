<?php

namespace App\Enums;

// Define an enum called StatusEnum in the App\Enums namespace
enum StatusEnum: string
{
    // Enum case for ACTIVE status with value 1
    case ACTIVE = '1';

    // Enum case for INACTIVE status with value 0
    case INACTIVE = '0';
}
