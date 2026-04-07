<?php declare(strict_types=1);

// routes/mood-history.php

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\MoodHistoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('mood-history')
    ->group(function (): void {
        Route::get('/', [MoodHistoryController::class, 'index'])
            ->name('mood-history.index');
        Route::get('export', [MoodHistoryController::class, 'export'])
            ->name('mood-history.export');
    });

