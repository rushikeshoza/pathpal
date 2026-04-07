<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\ReportedUserController;
use App\Routing\ReportedUserRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('users')
    ->group(function (): void {
        Route::get('reported-users', [ReportedUserController::class, 'index'])
            ->name('reported-users.index')
            ->middleware(ReportedUserRouteMiddleware::CAN_REPORTED_USERS_LIST);

        Route::get('reported-users/view/{reportUuid}', [ReportedUserController::class, 'view'])
            ->name('reported-users.view')
            ->middleware(ReportedUserRouteMiddleware::CAN_REPORTED_USERS_VIEW);
    });

