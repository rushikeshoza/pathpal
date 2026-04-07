<?php declare(strict_types=1);

// app/Enums/SubscriptionPlanDiscountTypeEnum.php

namespace App\Enums;

/**
 * How subscription plan discount is applied (Stripe coupon or none).
 */
enum SubscriptionPlanDiscountTypeEnum: string
{
    case NONE = 'none';
    case PERCENT = 'percent';
    case FIXED = 'fixed';
}
