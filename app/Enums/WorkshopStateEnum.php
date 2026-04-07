<?php

namespace App\Enums;

enum WorkshopStateEnum: string
{
    case Upcoming = 'Upcoming';
    case Past = 'Past';
    case Archived = 'Archived';
}
