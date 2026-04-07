<?php declare(strict_types=1);

// app/Enums/PaymentStatusEnum.php
namespace App\Enums;

enum PaymentStatusEnum: string
{
    case PENDING = 'PENDING';
    case COMPLETED = 'COMPLETED';
    case FAILED = 'FAILED';
    case REFUNDED = 'REFUNDED';
}
