<?php

namespace App\Enums;

/**
 * Class FrontendEnum
 *
 * Enumeration class for frontend-related values.
 */

enum FrontendEnum: string
{
    /**
     * The guard name used for frontend authentication.
     */
    case GuardName = 'frontend';

    /**
     * The view prefix for frontend-related views.
     */
    case ViewPrefix = 'frontend.';

    /**
     * The Frontend auth middleware prefix for frontend-routes.
     */
    case FrontendAuthMiddlewareName = "auth:frontend";
    /**
     * The Frontend guest middleware prefix for non auth route.
     */
    case FrontendGuestMiddlewareName = "guest:frontend";
}
