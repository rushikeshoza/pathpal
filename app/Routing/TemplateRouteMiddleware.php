<?php declare(strict_types=1);

// app/Routing/TemplateRouteMiddleware.php

namespace App\Routing;

/**
 * Route middleware for admin system templates (avoid duplicating can: literals).
 */
final class TemplateRouteMiddleware
{
    public const CAN_TEMPLATES_LIST = 'can:templates-list';

    public const CAN_TEMPLATES_UPDATE = 'can:templates-update';
}
