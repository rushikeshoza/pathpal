<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReviewController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
->prefix('reviews')->group(
    function () {
        Route::get('/', [ReviewController::class, 'index'])
            ->name('reviews.index')
            ->middleware('can:reviews-list');
        Route::get('view/{userUuid}', [ReviewController::class, 'view'])
            ->name('reviews.view')
            ->middleware('can:reviews-view');
        Route::put('change-status/{reviewUuid}', [ReviewController::class, 'changeStatus'])
            ->name('reviews.change-status')
            ->middleware('can:reviews-change-status');
    }
);
