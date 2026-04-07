<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\ChangePasswordController;

Route::middleware(AdminEnum::AdminGuestMiddlewareName->value)->group(
    function () {
        Route::get('login', [LoginController::class, 'index'])
            ->name('loginView');
        Route::post('login', [LoginController::class, 'login'])
            ->name('login');

        Route::get('forgot-password', [ForgotPasswordController::class, 'index'])
            ->name('forgot-password');
        Route::post('forgot-password', [ForgotPasswordController::class, 'forgot'])
            ->name('forgot-password-send');
    }
);

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->group(
    function () {
        Route::get('change-password', [ChangePasswordController::class, 'index'])
            ->name('change-password');
        Route::post('change-password', [ChangePasswordController::class, 'changePassword'])
            ->name('change-password-save');
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    }
);
