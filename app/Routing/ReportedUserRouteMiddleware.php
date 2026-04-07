<?php declare(strict_types=1);

// app/Routing/ReportedUserRouteMiddleware.php

namespace App\Routing;

/**
 * Route middleware aliases for admin reported-user routes (avoid duplicating string literals).
 */
final class ReportedUserRouteMiddleware
{
    public const CAN_REPORTED_USERS_LIST = 'can:reported-users-list';
    public const CAN_REPORTED_USERS_VIEW = 'can:reported-users-view';
}

