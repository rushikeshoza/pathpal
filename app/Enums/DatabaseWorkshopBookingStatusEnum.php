<?php declare(strict_types=1);

namespace App\Enums;

enum DatabaseWorkshopBookingStatusEnum: string
{
    case BOOKED = 'BOOKED';
    case NO_SHOW = 'NO_SHOW';
    case COMPLETED = 'ATTENDED';
    case CANCELLED = 'CANCELLED';
}
