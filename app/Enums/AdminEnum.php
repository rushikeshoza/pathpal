<?php

namespace App\Enums;

/**
 * Class AdminEnum
 *
 * Enumeration class for admin-related values.
 */

enum AdminEnum: string
{
    /**
     * The guard name used for admin authentication.
     */
    case GuardName = 'admin';

    /**
     * The view prefix for admin-related views.
     */
    case ViewPrefix = 'admin.';

    /**
     * The Admin auth middleware prefix for admin-routes.
     */
    case AdminAuthMiddlewareName = "auth:admin";
    /**
     * The Admin guest middleware prefix for non auth route.
     */
    case AdminGuestMiddlewareName = "guest:admin";
}
