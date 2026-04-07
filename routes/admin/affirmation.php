<?php declare(strict_types=1);

// routes/affirmation.php

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\AffirmationController;
use App\Routing\AffirmationRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('affirmations')
    ->group(
        function () {
            Route::get('/', [AffirmationController::class, 'index'])
                ->name('affirmations.index')
                ->middleware(AffirmationRouteMiddleware::CAN_LIST);
            Route::get('edit/{type}', [AffirmationController::class, 'edit'])
                ->name('affirmations.edit')
                ->middleware(AffirmationRouteMiddleware::CAN_UPDATE);
            Route::get('view/{type}', [AffirmationController::class, 'view'])
                ->name('affirmations.view')
                ->middleware(AffirmationRouteMiddleware::CAN_VIEW);
            Route::patch('{type}/toggle', [AffirmationController::class, 'toggle'])
                ->name('affirmations.toggle')
                ->middleware(AffirmationRouteMiddleware::CAN_UPDATE);
            Route::patch('{type}', [AffirmationController::class, 'update'])
                ->name('affirmations.update')
                ->middleware(AffirmationRouteMiddleware::CAN_UPDATE);
        }
    );
