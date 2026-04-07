<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CoachController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
->prefix('coaches')->group(
    function () {
        Route::get('/', [CoachController::class, 'index'])
            ->name('coaches.index')
            ->middleware('can:coaches-list');
        Route::get('create', [CoachController::class, 'create'])
            ->name('coaches.create')
            ->middleware('can:coaches-create');
        Route::post('store', [CoachController::class, 'store'])
            ->name('coaches.store')
            ->middleware('can:coaches-create');
        Route::delete('delete/{coachUuid}', [CoachController::class, 'delete'])
            ->name('coaches.delete')
            ->middleware('can:coaches-delete');
        Route::get('view/{coachUuid}', [CoachController::class, 'view'])
            ->name('coaches.view')
            ->middleware('can:coaches-view');
        Route::get('edit/{coachUuid}', [CoachController::class, 'edit'])
            ->name('coaches.edit')
            ->middleware('can:coaches-update');
        Route::post('update/{coachUuid}', [CoachController::class, 'update'])
            ->name('coaches.update')
            ->middleware('can:coaches-update');
    }
);
