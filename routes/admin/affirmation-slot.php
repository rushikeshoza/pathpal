<?php declare(strict_types=1);

// routes/affirmation-slot.php

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\AffirmationSlotController;
use App\Routing\AffirmationSlotRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('affirmation-slots')
    ->group(
        function () {
            Route::post('preview', [AffirmationSlotController::class, 'previewSlots'])
                ->name('affirmation-slots.preview')
                ->middleware(AffirmationSlotRouteMiddleware::CAN_CREATE);
            Route::post('save-generated', [AffirmationSlotController::class, 'saveGeneratedSlots'])
                ->name('affirmation-slots.save-generated')
                ->middleware(AffirmationSlotRouteMiddleware::CAN_CREATE);
            Route::get('/', [AffirmationSlotController::class, 'index'])
                ->name('affirmation-slots.index')
                ->middleware(AffirmationSlotRouteMiddleware::CAN_LIST);
            Route::get('generate/{type}', [AffirmationSlotController::class, 'generateForm'])
                ->name('affirmation-slots.generate')
                ->where('type', 'morning|evening')
                ->middleware(AffirmationSlotRouteMiddleware::CAN_CREATE);
            Route::get('{slotUuid}', [AffirmationSlotController::class, 'show'])
                ->name('affirmation-slots.show')
                ->middleware(AffirmationSlotRouteMiddleware::CAN_VIEW)
                ->whereUuid('slotUuid');
            Route::delete('{slotUuid}', [AffirmationSlotController::class, 'delete'])
                ->name('affirmation-slots.delete')
                ->middleware(AffirmationSlotRouteMiddleware::CAN_DELETE)
                ->whereUuid('slotUuid');
        }
    );
