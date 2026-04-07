<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get(
    '/',
    function () {
        if (Auth::guard(AdminEnum::GuardName->value)->check()) {
            return Redirect::route(AdminEnum::GuardName->value . '.dashboard');
        }

        if (Auth::guard('web')->check()) {
            return Redirect::route('frontend.dashboard');
        }

        return Redirect::route('frontend.home');
    }
);
