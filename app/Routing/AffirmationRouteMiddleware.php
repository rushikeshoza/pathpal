<?php declare(strict_types=1);

// app/Routing/AffirmationRouteMiddleware.php

namespace App\Routing;

/**
 * Centralized route middleware strings to avoid Sonar duplication across route files.
 */
final class AffirmationRouteMiddleware
{
    public const CAN_LIST = 'can:affirmations-list';

    public const CAN_UPDATE = 'can:affirmations-update';

    public const CAN_VIEW = 'can:affirmations-view';
}

