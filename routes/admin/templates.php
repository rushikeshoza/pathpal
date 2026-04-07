<?php declare(strict_types=1);

// routes/templates.php

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Routing\TemplateRouteMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('templates')
    ->group(function (): void {
        Route::get('/', [EmailTemplateController::class, 'index'])
            ->name('templates.index')
            ->middleware(TemplateRouteMiddleware::CAN_TEMPLATES_LIST);
        Route::get('edit/{templateUuid}', [EmailTemplateController::class, 'edit'])
            ->name('templates.edit')
            ->middleware(TemplateRouteMiddleware::CAN_TEMPLATES_UPDATE);
        Route::post('update/{templateUuid}', [EmailTemplateController::class, 'update'])
            ->name('templates.update')
            ->middleware(TemplateRouteMiddleware::CAN_TEMPLATES_UPDATE);
    });
