<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ResourceSectionController;
use App\Routing\ResourceSectionRouteMiddleware;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('resource-sections')
    ->group(function (): void {
        Route::get('/', [ResourceSectionController::class, 'index'])
            ->name('resource-sections.index')
            ->middleware(ResourceSectionRouteMiddleware::CAN_RESOURCE_SECTION_LIST);

        Route::get('create', [ResourceSectionController::class, 'create'])
            ->name('resource-sections.create')
            ->middleware(ResourceSectionRouteMiddleware::CAN_RESOURCE_SECTION_CREATE);

        Route::post('/', [ResourceSectionController::class, 'store'])
            ->name('resource-sections.store')
            ->middleware(ResourceSectionRouteMiddleware::CAN_RESOURCE_SECTION_CREATE);

        Route::get('edit/{resourceSectionUuid}', [ResourceSectionController::class, 'edit'])
            ->name('resource-sections.edit')
            ->middleware(ResourceSectionRouteMiddleware::CAN_RESOURCE_SECTION_UPDATE);

        Route::put('{resourceSectionUuid}', [ResourceSectionController::class, 'update'])
            ->name('resource-sections.update')
            ->middleware(ResourceSectionRouteMiddleware::CAN_RESOURCE_SECTION_UPDATE);

        Route::delete('delete/{resourceSectionUuid}', [ResourceSectionController::class, 'delete'])
            ->name('resource-sections.delete')
            ->middleware(ResourceSectionRouteMiddleware::CAN_RESOURCE_SECTION_DELETE);
    });
