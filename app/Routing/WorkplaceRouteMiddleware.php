<?php

declare(strict_types=1);

namespace App\Routing;

/**
 * Route middleware aliases for admin workplace routes.
 */
final class WorkplaceRouteMiddleware
{
    public const CAN_WORKPLACES_LIST = 'can:workplaces-list';
    public const CAN_WORKPLACES_CREATE = 'can:workplaces-create';
    public const CAN_WORKPLACES_UPDATE = 'can:workplaces-update';
    public const CAN_WORKPLACES_DELETE = 'can:workplaces-delete';
    public const CAN_WORKPLACES_ASSIGN_SUBSCRIPTION = 'can:workplaces-assign-subscription';
    public const CAN_WORKPLACES_MANAGE_SERVICES = 'can:workplaces-manage-services';
    public const CAN_WORKPLACES_VIEW_EMPLOYEES = 'can:workplaces-view-employees';

    /**
     * Kernel alias for {@see \App\Http\Middleware\WorkplaceEmployeeListAccessMiddleware}.
     */
    public const EMPLOYEE_LIST_ACCESS = 'workplace-employee-list-access';
    public const CAN_WORKPLACES_IMPORT_EMPLOYEES = 'can:workplaces-import-employees';
    public const CAN_WORKPLACES_REASSIGN_EMPLOYEES = 'can:workplaces-reassign-employees';
}
