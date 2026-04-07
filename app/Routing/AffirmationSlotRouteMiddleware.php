<?php declare(strict_types=1);

// app/Routing/AffirmationSlotRouteMiddleware.php

namespace App\Routing;

/**
 * Centralized route middleware strings to avoid Sonar duplication across route files.
 */
final class AffirmationSlotRouteMiddleware
{
    public const CAN_CREATE = 'can:affirmation-slots-create';

    public const CAN_LIST = 'can:affirmation-slots-list';

    public const CAN_VIEW = 'can:affirmation-slots-view';

    public const CAN_DELETE = 'can:affirmation-slots-delete';
}

