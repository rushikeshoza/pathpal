<?php declare(strict_types=1);

namespace App\Routing;

/**
 * Route middleware aliases for admin front-user routes (avoid duplicating string literals).
 */
final class FrontUserRouteMiddleware
{
    public const CAN_FRONT_USERS_LIST = 'can:front-users-list';
    public const CAN_FRONT_USERS_UPDATE = 'can:front-users-update';
    public const CAN_FRONT_USERS_DELETE = 'can:front-users-delete';
    public const CAN_FRONT_USERS_VIEW = 'can:front-users-view';
    public const CAN_FRONT_USERS_CHANGE_PASSWORD = 'can:front-users-change-password';
    public const CAN_FRONT_USERS_CHANGE_STATUS = 'can:front-users-change-status';
}

