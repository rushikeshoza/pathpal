<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\WorkplaceEmployeeUserDeleteController;
use App\Http\Controllers\Admin\WorkplaceEmployeeUserRosterController;
use App\Http\Controllers\Admin\WorkplaceEmployeeUserStatusController;
use App\Http\Controllers\Admin\WorkplaceEmployeeUserController;
use App\Routing\WorkplaceRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->middleware(WorkplaceRouteMiddleware::EMPLOYEE_LIST_ACCESS)
    ->get('workplace/employee', [WorkplaceEmployeeUserController::class, 'index'])
    ->name('workplace-employee-users.index');

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->middleware(WorkplaceRouteMiddleware::EMPLOYEE_LIST_ACCESS)
    ->get('workplace-employee-users', [WorkplaceEmployeeUserController::class, 'index'])
    ->name('workplace-employee-users.legacy-index');

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workplace-employee-users')
    ->controller(WorkplaceEmployeeUserController::class)
    ->group(function (): void {
        Route::get('create', 'create')
            ->name('workplace-employee-users.create')
            ->middleware('can:users-create');

        Route::post('/', 'store')
            ->name('workplace-employee-users.store')
            ->middleware('can:users-create');

        Route::get('{rosterUuid}/edit', 'edit')
            ->name('workplace-employee-users.edit')
            ->middleware('can:users-update');

        Route::put('{rosterUuid}', 'update')
            ->name('workplace-employee-users.update')
            ->middleware('can:users-update');
    });

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workplace-employee-users')
    ->controller(WorkplaceEmployeeUserDeleteController::class)
    ->group(function (): void {
        Route::delete('{rosterUuid}', 'destroy')
            ->name('workplace-employee-users.destroy')
            ->middleware('can:users-delete');
    });

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workplace-employee-users')
    ->controller(WorkplaceEmployeeUserStatusController::class)
    ->group(function (): void {
        Route::put('{rosterUuid}/block', 'block')
            ->name('workplace-employee-users.block')
            ->middleware('can:users-change-status');

        Route::put('{rosterUuid}/unblock', 'unblock')
            ->name('workplace-employee-users.unblock')
            ->middleware('can:users-change-status');
    });

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workplace-employee-users')
    ->controller(WorkplaceEmployeeUserRosterController::class)
    ->group(function (): void {
        Route::put('roster/workplace', 'reassignRoster')
            ->name('workplace-employee-users.reassign-roster')
            ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_REASSIGN_EMPLOYEES);
    });
