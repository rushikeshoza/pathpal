<?php declare(strict_types=1);

// app/Enums/PaymentTypeEnum.php
namespace App\Enums;

enum PaymentTypeEnum: string
{
    case SUBSCRIPTION = 'SUBSCRIPTION';
    case WORKSHOP = 'WORKSHOP';
}
