<?php declare(strict_types=1);

namespace App\Enums;

enum WorkshopBookingStatusEnum: string
{
    case Available = 'Available';
    case Booked = 'Booked';
    case Full = 'Full';
    case Completed = 'Completed';
    case Archived = 'Archived';
    case Cancelled = 'Cancelled';
}
