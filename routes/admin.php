<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ResetPasswordController;

Route::get('/admin', function () {
    if (Auth::guard(AdminEnum::GuardName->value)->check()) {
        return Redirect::route('admin.dashboard');
    }

    return Redirect::route('admin.loginView');
});

Route::group(
    ['prefix' => AdminEnum::GuardName->value, 'as' => 'admin.'],
    function () {
        foreach (glob(__DIR__ . '/admin/*.php') as $routeFile) {
            require_once $routeFile;
        }
    }
);

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'index'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.reset.save');
