<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminUserController as UserController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('admin-users')
    ->group(function () {
        Route::get('/', [UserController::class, 'index'])
            ->name('admin-users.index')
            ->middleware('can:admin-users-list');
        Route::get('create', [UserController::class, 'create'])
            ->name('admin-users.create')
            ->middleware('can:admin-users-create');
        Route::post('store', [UserController::class, 'store'])
            ->name('admin-users.store')
            ->middleware('can:admin-users-create');
        Route::get('edit/{adminUserUuid}', [UserController::class, 'edit'])
            ->name('admin-users.edit')
            ->middleware('can:admin-users-update');
        Route::post('update/{adminUserUuid}', [UserController::class, 'update'])
            ->name('admin-users.update')
            ->middleware('can:admin-users-update');
        Route::delete('delete/{adminUserUuid}', [UserController::class, 'delete'])
            ->name('admin-users.delete')
            ->middleware('can:admin-users-delete');
        Route::get('view/{adminUserUuid}', [UserController::class, 'view'])
            ->name('admin-users.view')
            ->middleware('can:admin-users-view');
        Route::get('change-password/{adminUserUuid}', [UserController::class, 'showChangePassword'])
            ->name('admin-users.change-password')
            ->middleware('can:admin-users-change-password');
        Route::put("change-status/{adminUserUuid}", [UserController::class, "changeStatus"])
            ->name("admin-users.change-status")
            ->middleware("can:admin-users-change-status");
        Route::post('change-password/{adminUserUuid}', [UserController::class, 'changePassword'])
            ->name('admin-users.change-password')
            ->middleware('can:admin-users-change-password');
    }
);
