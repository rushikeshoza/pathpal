<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ResourceCategoryController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
->prefix('resource-categories')->group(
    function () {
        Route::get('/', [ResourceCategoryController::class, 'index'])
            ->name('resource-categories.index')
            ->middleware('can:resource-category-list');
        Route::get('create', [ResourceCategoryController::class, 'create'])
            ->name('resource-categories.create')
            ->middleware('can:resource-category-create');
        Route::post('/', [ResourceCategoryController::class, 'store'])
            ->name('resource-categories.store')
            ->middleware('can:resource-category-create');
        Route::get('edit/{resourceCategoryUuid}', [ResourceCategoryController::class, 'edit'])
            ->name('resource-categories.edit')
            ->middleware('can:resource-category-update');
        Route::put('{resourceCategoryUuid}', [ResourceCategoryController::class, 'update'])
            ->name('resource-categories.update')
            ->middleware('can:resource-category-update');
        Route::delete('delete/{resourceCategoryUuid}', [ResourceCategoryController::class, 'delete'])
            ->name('resource-categories.delete')
            ->middleware('can:resource-category-delete');
    }
);
