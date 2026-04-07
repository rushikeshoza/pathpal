<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminUserController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
->prefix('admin-users')->group(
    function () {
        Route::get('/', [AdminUserController::class, 'index'])
            ->name('admin-users.index')
            ->middleware('can:admin-users-list');
        Route::get('create', [AdminUserController::class, 'create'])
            ->name('admin-users.create')
            ->middleware('can:admin-users-create');
        Route::post('store', [AdminUserController::class, 'store'])
            ->name('admin-users.store')
            ->middleware('can:admin-users-create');
        Route::get('edit/{adminUserUuid}', [AdminUserController::class, 'edit'])
            ->name('admin-users.edit')
            ->middleware('can:admin-users-update');
        Route::post('update/{adminUserUuid}', [AdminUserController::class, 'update'])
            ->name('admin-users.update')
            ->middleware('can:admin-users-update');
        Route::delete('delete/{adminUserUuid}', [AdminUserController::class, 'delete'])
            ->name('admin-users.delete')
            ->middleware('can:admin-users-delete');
        Route::get('view/{adminUserUuid}', [AdminUserController::class, 'view'])
            ->name('admin-users.view')
            ->middleware('can:admin-users-view');
        Route::get('change-password/{adminUserUuid}', [AdminUserController::class, 'showChangePassword'])
            ->name('admin-users.change-password')
            ->middleware('can:admin-users-change-password');
        Route::post('change-password/{adminUserUuid}', [AdminUserController::class, 'changePassword'])
            ->name('admin-users.change-password')
            ->middleware('can:admin-users-change-password');
    }
);
