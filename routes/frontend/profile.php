<?php

use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\KycController;
use App\Http\Controllers\Web\PathSelectionController;
use App\Http\Controllers\Web\ProfileBioController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\ProfileFieldController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:web')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout.perform');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::controller(KycController::class)->group(function () {
        Route::get('/kyc', 'index')->name('kyc.info');
        Route::post('/kyc', 'store')->name('kyc.store');
        Route::get('/get-states/{countryId}', 'getStates')->name('get.states');
        Route::get('/get-cities/{stateId}', 'getCities')->name('get.cities');
    });

    Route::get('/path-selection', [PathSelectionController::class, 'index'])->name('path.selection');
    Route::view('/subscription', 'frontend.subscription.index')->name('subscription.info');

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.index');
        Route::post('/profile/toggle-anonymity', 'toggleAnonymity')->name('profile.toggle.anonymity');
    });

    Route::controller(ProfileFieldController::class)->group(function () {
        Route::post('/profile/update-phone', 'updatePhone')->name('profile.update.phone');
        Route::post('/profile/update-email', 'updateEmail')->name('profile.update.email');
        Route::post('/profile/update-field', 'updateField')->name('profile.update.field');
        Route::post('/profile/toggle-visibility', 'toggleVisibility')->name('profile.toggle.visibility');
        Route::get('/profile/verify-email/{token}', 'verifyEmailChange')->name('profile.verify.email');
        Route::post('/profile/unblock/{id}', 'unblock')->name('profile.unblock');
    });

    Route::controller(ProfileBioController::class)->group(function () {
        Route::put('/profile/bio', 'updateBio')->name('profile.bio.update');
    });
});
