<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\ResourceController;
use App\Routing\ResourceRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
->prefix('resources')->group(
    function () {
        Route::get('/', [ResourceController::class, 'index'])
            ->name('resources.index')
            ->middleware('can:resources-list');
        Route::get('create', [ResourceController::class, 'create'])
            ->name('resources.create')
            ->middleware('can:resources-create');
        Route::post('/', [ResourceController::class, 'store'])
            ->name('resources.store')
            ->middleware('can:resources-create');
        Route::post('upload-chunk', [ResourceController::class, 'uploadChunk'])
            ->name('resources.upload-chunk');
        Route::get('edit/{resourceUuid}', [ResourceController::class, 'edit'])
            ->name('resources.edit')
            ->middleware(ResourceRouteMiddleware::CAN_RESOURCES_UPDATE);
        Route::get('media/{resourceUuid}/{mediaKey}', [ResourceController::class, 'viewMedia'])
            ->name('resources.media')
            ->middleware(ResourceRouteMiddleware::CAN_RESOURCES_UPDATE)
            ->whereUuid('resourceUuid');
        Route::put('{resourceUuid}', [ResourceController::class, 'update'])
            ->name('resources.update')
            ->middleware(ResourceRouteMiddleware::CAN_RESOURCES_UPDATE)
            ->whereUuid('resourceUuid');
        Route::delete('{resourceUuid}', [ResourceController::class, 'delete'])
            ->name('resources.delete')
            ->middleware('can:resources-delete')
            ->whereUuid('resourceUuid');
    }
);
