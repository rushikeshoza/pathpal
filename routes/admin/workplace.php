<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\WorkplaceController;
use App\Http\Controllers\Admin\WorkplaceCrudController;
use App\Http\Controllers\Admin\WorkplaceEmployeeCsvImportController;
use App\Http\Controllers\Admin\WorkplaceEmployeeUserController;
use App\Http\Controllers\Admin\WorkplaceServicesController;
use App\Routing\WorkplaceRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->group(function (): void {
    Route::controller(WorkplaceController::class)->group(function (): void {
        Route::get('employees', 'viewEmployeesByQuery')
            ->name('employees.index')
            ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_VIEW_EMPLOYEES);
    });

    Route::prefix('workplaces')->group(function (): void {
        Route::controller(WorkplaceController::class)->group(function (): void {
            Route::get('/', 'index')
                ->name('workplaces.index')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_LIST);

            Route::delete('delete/{workplaceUuid}', 'delete')
                ->name('workplaces.delete')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_DELETE);

            Route::get('assign-subscription/{workplaceUuid}', 'assignSubscription')
                ->name('workplaces.assign-subscription')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_ASSIGN_SUBSCRIPTION);

            Route::get('manage-services/{workplaceUuid}', 'manageServices')
                ->name('workplaces.manage-services')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);
        });

        Route::controller(WorkplaceCrudController::class)->group(function (): void {
            Route::get('create', 'create')
                ->name('workplaces.create')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_CREATE);

            Route::post('store', 'store')
                ->name('workplaces.store')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_CREATE);

            Route::get('edit/{workplaceUuid}', 'edit')
                ->name('workplaces.edit')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_UPDATE);

            Route::put('update/{workplaceUuid}', 'update')
                ->name('workplaces.update')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_UPDATE);
        });

        Route::get('employees/{workplaceUuid}', [WorkplaceEmployeeUserController::class, 'index'])
            ->name('workplaces.employees')
            ->middleware(WorkplaceRouteMiddleware::EMPLOYEE_LIST_ACCESS);

        Route::controller(WorkplaceEmployeeCsvImportController::class)->group(function (): void {
            Route::get('{workplaceUuid}/employees/import/sample', 'downloadEmployeesImportSample')
                ->name('workplaces.employees.import.sample')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_IMPORT_EMPLOYEES);

            Route::get('{workplaceUuid}/employees/import/status/{reportUuid}', 'importEmployeesImportStatus')
                ->name('workplaces.employees.import.status')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_IMPORT_EMPLOYEES);

            Route::get('{workplaceUuid}/employees/import/result/{reportUuid}', 'importEmployeesResult')
                ->name('workplaces.employees.import.result')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_IMPORT_EMPLOYEES);

            Route::get('{workplaceUuid}/employees/import', 'importEmployeesForm')
                ->name('workplaces.employees.import')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_IMPORT_EMPLOYEES);

            Route::post('{workplaceUuid}/employees/import', 'importEmployeesStore')
                ->name('workplaces.employees.import.store')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_IMPORT_EMPLOYEES);
        });

        Route::controller(WorkplaceServicesController::class)->group(function (): void {
            Route::get('{workplaceUuid}/my-services', 'index')
                ->name('workplaces.my-services.index')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);

            Route::get('{workplaceUuid}/my-services/create', 'create')
                ->name('workplaces.my-services.create')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);

            Route::post('{workplaceUuid}/my-services', 'store')
                ->name('workplaces.my-services.store')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);

            Route::get('{workplaceUuid}/my-services/{serviceUuid}/edit', 'edit')
                ->name('workplaces.my-services.edit')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);

            Route::put('{workplaceUuid}/my-services/{serviceUuid}', 'update')
                ->name('workplaces.my-services.update')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);

            Route::delete('{workplaceUuid}/my-services/{serviceUuid}', 'destroy')
                ->name('workplaces.my-services.destroy')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);

            Route::get('{workplaceUuid}/my-services/{serviceUuid}/download', 'download')
                ->name('workplaces.my-services.download')
                ->middleware(WorkplaceRouteMiddleware::CAN_WORKPLACES_MANAGE_SERVICES);
        });
    });
});
