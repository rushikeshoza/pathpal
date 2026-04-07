<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\BlockedUserController;
use App\Routing\BlockedUserRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('users')
    ->group(function (): void {
        Route::get('blocked-users', [BlockedUserController::class, 'index'])
            ->name('blocked-users.index')
            ->middleware(BlockedUserRouteMiddleware::CAN_BLOCKED_USERS_LIST);

        Route::get('blocked-users/view/{blockUuid}', [BlockedUserController::class, 'view'])
            ->name('blocked-users.view')
            ->middleware(BlockedUserRouteMiddleware::CAN_BLOCKED_USERS_VIEW);
    });

