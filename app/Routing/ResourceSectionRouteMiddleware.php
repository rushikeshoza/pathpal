<?php declare(strict_types=1);

// app/Routing/ResourceSectionRouteMiddleware.php

namespace App\Routing;

/**
 * Route middleware aliases for admin resource-section routes (avoid duplicating string literals).
 */
final class ResourceSectionRouteMiddleware
{
    public const CAN_RESOURCE_SECTION_LIST = 'can:resource-section-list';
    public const CAN_RESOURCE_SECTION_CREATE = 'can:resource-section-create';
    public const CAN_RESOURCE_SECTION_UPDATE = 'can:resource-section-update';
    public const CAN_RESOURCE_SECTION_DELETE = 'can:resource-section-delete';
}

