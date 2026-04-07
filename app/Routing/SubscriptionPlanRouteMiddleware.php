<?php declare(strict_types=1);

// app/Routing/SubscriptionPlanRouteMiddleware.php

namespace App\Routing;

final class SubscriptionPlanRouteMiddleware
{
    public const CAN_LIST = 'can:subscription-plans-list';

    public const CAN_UPDATE = 'can:subscription-plans-update';
}

