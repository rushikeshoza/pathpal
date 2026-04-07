<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RoleController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix('roles')->group(
    function () {
        Route::get('/', [RoleController::class, 'index'])
            ->name('roles.index')
            ->middleware('can:roles-list');
        Route::get('create', [RoleController::class, 'create'])
            ->name('roles.create')
            ->middleware('can:roles-create');
        Route::post('store', [RoleController::class, 'store'])
            ->name('roles.store')
            ->middleware('can:roles-create');
        Route::get('edit/{roleUuid}', [RoleController::class, 'edit'])
            ->name('roles.edit')
            ->middleware('can:roles-update');
        Route::post('update/{roleUuid}', [RoleController::class, 'update'])
            ->name('roles.update')
            ->middleware('can:roles-update');
        Route::delete('delete/{roleUuid}', [RoleController::class, 'delete'])
            ->name('roles.delete')
            ->middleware('can:roles-delete');
        Route::get('view/{roleUuid}', [RoleController::class, 'view'])
            ->name('roles.view')
            ->middleware('can:roles-view');
    }
);
