<?php

namespace App\Enums;

// Define an enumeration class for NotificationTypeEnum with integer values
enum NotificationTypeEnum:int
{
    // Define cases for different notification types with their corresponding integer values

    // SMS notification type with value 1
    case SMS = 1;

    // Email notification type with value 2
    case EMAIL = 2;

    // Push notification type with value 3
    case PUSH = 3;
}

