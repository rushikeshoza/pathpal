<?php

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\WorkshopActionsController;
use App\Http\Controllers\Admin\WorkshopCategoryController;
use App\Http\Controllers\Admin\WorkshopController;
use App\Http\Controllers\Admin\WorkshopRecordingController as AdminWorkshopRecordingController;
use App\Routing\WorkshopRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workshops')
    ->controller(WorkshopController::class)
    ->group(function () {
        Route::get('/', 'index')
            ->name('workshops.index')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_LIST);

        Route::get('create', 'create')
            ->name('workshops.create')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_CREATE);

        Route::post('store', 'store')
            ->name('workshops.store')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_CREATE);

        Route::get('edit/{workshopId}', 'edit')
            ->name('workshops.edit')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_UPDATE);

        Route::put('update/{workshopId}', 'update')
            ->name('workshops.update')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_UPDATE);
    });

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workshops')
    ->controller(WorkshopActionsController::class)
    ->group(function () {
        Route::get('bookings', 'bookingManagement')
            ->name('workshops.bookings.index')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_VIEW_BOOKINGS);

        Route::get('bookings/{workshopId}', 'bookings')
            ->name('workshops.bookings')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_VIEW_BOOKINGS);

        Route::post('cancel/{workshopId}', 'cancel')
            ->name('workshops.cancel')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_CANCEL);

        Route::post('toggle-feature/{workshopId}', 'toggleFeatured')
            ->name('workshops.toggle-feature')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_TOGGLE_FEATURE);

        Route::delete('delete/{workshopId}', 'delete')
            ->name('workshops.delete')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_DELETE);
    });

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workshops')
    ->controller(AdminWorkshopRecordingController::class)
    ->group(function () {
        // Register specific paths before upload-recording/{workshopId} or "initiate"/"complete"
        // are captured as the workshopId segment.
        Route::post('upload-recording/initiate/{workshopId}', 'initiateRecordingUpload')
            ->name('workshops.upload-recording.initiate')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_UPLOAD_RECORDING);

        Route::post('upload-recording/complete/{workshopId}', 'completeRecordingUpload')
            ->name('workshops.upload-recording.complete')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_UPLOAD_RECORDING);

        Route::post('upload-recording/{workshopId}', 'uploadRecording')
            ->name('workshops.upload-recording')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_UPLOAD_RECORDING);

        Route::get('recording/{workshopId}', 'recording')
            ->name('workshops.recording')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_UPLOAD_RECORDING);
    });

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('workshops/categories')
    ->controller(WorkshopCategoryController::class)
    ->group(function () {
        Route::get('/', 'index')
            ->name('workshops.categories.index')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_LIST);

        Route::get('create', 'create')
            ->name('workshops.categories.create')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_CREATE);

        Route::post('/', 'store')
            ->name('workshops.categories.store')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_CREATE);

        Route::delete('{categoryId}', 'delete')
            ->name('workshops.categories.delete')
            ->middleware(WorkshopRouteMiddleware::CAN_WORKSHOPS_DELETE);
    });
