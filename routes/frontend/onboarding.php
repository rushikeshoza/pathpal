<?php

use App\Http\Controllers\Web\Onboarding\ConnectionProfileController;
use App\Http\Controllers\Web\Onboarding\ConnectionProfileGetStartedController;
use App\Http\Controllers\Web\Onboarding\ConnectionProfileMediaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:web')->group(function () {
    Route::controller(ConnectionProfileController::class)->group(function () {
        Route::get('/onboarding/getting-to-know-you', 'step1')->name('onboarding.step1');
        Route::post('/onboarding/getting-to-know-you', 'storeStep1')->name('onboarding.step1.store');
        Route::get('/onboarding/type-of-grief', 'step2')->name('onboarding.step2');
        Route::post('/onboarding/type-of-grief', 'storeStep2')->name('onboarding.step2.store');
    });

    Route::controller(ConnectionProfileMediaController::class)->group(function () {
        Route::get('/onboarding/bio-photos', 'step3')->name('onboarding.step3');
        Route::post('/onboarding/bio-photos', 'storeStep3')->name('onboarding.step3.store');
        Route::get('/onboarding/photos', 'photos')->name('onboarding.profile.photos');
        Route::post('/onboarding/photos/store', 'storePhoto')->name('onboarding.profile.photos.store');
        Route::post('/onboarding/photos/delete', 'deletePhoto')->name('onboarding.profile.photos.delete');
        Route::post('/onboarding/photos/skip', 'skipPhotos')->name('onboarding.profile.photos.skip');
    });

    Route::controller(ConnectionProfileGetStartedController::class)->group(function () {
        Route::get('/onboarding/get-started', 'step4')->name('onboarding.get.started');
        Route::post('/onboarding/get-started', 'storeStep4')->name('onboarding.get.started.store');
    });
});
