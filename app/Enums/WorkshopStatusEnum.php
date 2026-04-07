<?php

namespace App\Enums;

enum WorkshopStatusEnum: string
{
    case Draft = 'DRAFT';
    case Published = 'PUBLISHED';
    case Cancelled = 'CANCELLED';
    case Completed = 'COMPLETED';
}
