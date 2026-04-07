<?php

use App\Http\Controllers\Web\ForgotPasswordController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:web')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'show')->name('login');
        Route::post('/login', 'login')->name('login.submit');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('/signup/{userType}', 'create')->name('signup');
        Route::post('/signup/{userType}/store', 'store')->name('user.store');
        Route::get('/email/confirm', 'showConfirmationSentPage')->name('confirm.email');
        Route::post('/email/verification/resend', 'emailVerificationResend')
            ->name('email.verification.resend')
            ->middleware('throttle:1,1');
    });

    Route::controller(GoogleAuthController::class)->group(function () {
        Route::get('/auth/google/callback', 'callback')->name('auth.google.callback');
        Route::get('/auth/google/{userType}', 'redirect')->name('auth.google.redirect');
    });
});

Route::middleware('web')->group(function () {
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('/forgot-password', 'showLinkRequestForm')->name('password.request');
        Route::post('/forgot-password', 'sendResetLinkEmail')->name('password.email');
        Route::get('/check-reset-email', 'showCheckResetEmail')->name('check.reset.email');
        Route::get('/password/reset/{token}', 'showResetForm')->name('password.reset.token');
        Route::post('/password/reset', 'reset')->name('password.reset.submit');
    });
});
