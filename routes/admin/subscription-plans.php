<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Routing\SubscriptionPlanRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('subscription-plans')
    ->group(function (): void {
        Route::get('/', [SubscriptionPlanController::class, 'index'])
            ->name('subscription-plans.index')
            ->middleware(SubscriptionPlanRouteMiddleware::CAN_LIST);

        Route::get('{planUuid}/edit', [SubscriptionPlanController::class, 'edit'])
            ->name('subscription-plans.edit')
            ->middleware(SubscriptionPlanRouteMiddleware::CAN_UPDATE);

        Route::put('{planUuid}', [SubscriptionPlanController::class, 'update'])
            ->name('subscription-plans.update')
            ->middleware(SubscriptionPlanRouteMiddleware::CAN_UPDATE);
    });
