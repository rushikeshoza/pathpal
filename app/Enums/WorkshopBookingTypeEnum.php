<?php declare(strict_types=1);

namespace App\Enums;

enum WorkshopBookingTypeEnum: string
{
    case Paid = 'PAID';
    case Free = 'FREE';
}
