<?php

use App\Enums\UserTypeEnum;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\WebhookController;
use App\Http\Controllers\Web\WorkshopController;
use App\Http\Controllers\Web\ZoomWebhookController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'frontend.home.index', [
    'userWorkplace' => UserTypeEnum::WORKPLACE->value,
    'userIndividual' => UserTypeEnum::INDIVIDUAL->value,
])->name('home')->middleware('guest:web');

Route::view('/terms-conditions', 'frontend.terms-conditions')->name('terms.conditions');
Route::view('/privacy-policy', 'frontend.privacy-policy')->name('privacy.policy');
Route::view('/help-center', 'frontend.help.index')->name('help.center');

Route::get('/email/verify/{token}', [UserController::class, 'emailVerify'])->name('email.verify');
Route::get('/workshops/{uuid}/ics', [WorkshopController::class, 'icsDownload'])->name('workshops.ics');

Route::middleware(['web'])->group(function () {
    Route::post('/stripe/webhook', [WebhookController::class, 'handle'])->name('stripe.webhook');
    Route::post('/zoom/webhook', [ZoomWebhookController::class, 'handle'])->name('zoom.webhook');
});
