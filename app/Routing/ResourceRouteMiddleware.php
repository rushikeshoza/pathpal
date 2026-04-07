<?php declare(strict_types=1);

// app/Routing/ResourceRouteMiddleware.php

namespace App\Routing;

/**
 * Route middleware aliases for admin resource routes (avoid duplicating string literals).
 */
final class ResourceRouteMiddleware
{
    public const CAN_RESOURCES_UPDATE = 'can:resources-update';
}
