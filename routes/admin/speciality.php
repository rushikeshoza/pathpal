<?php

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\SpecialityController;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('specialities')->group(
    function () {
        Route::get('/', [SpecialityController::class, 'index'])
            ->name('specialities.index')
            ->middleware('can:specialities-list');
        Route::get('create', [SpecialityController::class, 'create'])
            ->name('specialities.create')
            ->middleware('can:specialities-create');
        Route::post('store', [SpecialityController::class, 'store'])
            ->name('specialities.store')
            ->middleware('can:specialities-create');
        Route::delete('delete/{specialityUuid}', [SpecialityController::class, 'delete'])
            ->name('specialities.delete')
            ->middleware('can:specialities-delete');
        Route::get('view/{specialityUuid}', [SpecialityController::class, 'view'])
            ->name('specialities.view')
            ->middleware('can:specialities-view');
        Route::get('edit/{specialityUuid}', [SpecialityController::class, 'edit'])
            ->name('specialities.edit')
            ->middleware('can:specialities-update');
        Route::post('update/{specialityUuid}', [SpecialityController::class, 'update'])
            ->name('specialities.update')
            ->middleware('can:specialities-update');
    }
);
