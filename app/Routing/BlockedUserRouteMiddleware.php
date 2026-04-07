<?php declare(strict_types=1);

// app/Routing/BlockedUserRouteMiddleware.php

namespace App\Routing;

/**
 * Route middleware aliases for admin blocked-user routes (avoid duplicating string literals).
 */
final class BlockedUserRouteMiddleware
{
    public const CAN_BLOCKED_USERS_LIST = 'can:blocked-users-list';
    public const CAN_BLOCKED_USERS_VIEW = 'can:blocked-users-view';
}

