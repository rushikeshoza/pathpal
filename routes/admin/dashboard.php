<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->get('dashboard', [AdminDashboardController::class, 'index'])
    ->name('dashboard');
