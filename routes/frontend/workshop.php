<?php

use App\Http\Controllers\Web\ArchivedWorkshopController;
use App\Http\Controllers\Web\StripeController;
use App\Http\Controllers\Web\WorkplaceServiceController;
use App\Http\Controllers\Web\WorkshopAlertController;
use App\Http\Controllers\Web\WorkshopController;
use App\Http\Controllers\Web\WorkshopMeetingController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:web')->group(function () {
    Route::controller(WorkshopController::class)->group(function () {
        Route::get('/workshops', 'index')->name('workshops.index');
        Route::get('/workshops/list', 'list')->name('workshops.list');
        Route::get('/workshops/{uuid}', 'detail')
            ->name('workshops.detail')
            ->where('uuid', '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}');
        Route::get('/workshops/list-by-date', 'listByDate')->name('workshops.list-by-date');
        Route::post('/workshops/review', 'submitReview')->name('workshops.review');
        Route::get('/workshops/review-cancel', 'cancelReview')->name('workshops.review-cancel');
        Route::post('/workshops/book-free/{uuid}', 'bookFree')->name('workshops.book-free');
        Route::get('/workshops/date/{date}', 'dateView')->name('workshops.date-view');
    });

    Route::post('/workshops/notify-me', [WorkshopAlertController::class, 'store'])->name('workshops.notify-me');

    Route::controller(ArchivedWorkshopController::class)->group(function () {
        Route::get('/archived-workshops', 'index')->name('workshops.archived-index');
        Route::get('/archived-workshops/list', 'list')->name('workshops.archived-list');
    });

    Route::controller(WorkshopMeetingController::class)->group(function () {
        Route::get('/workshops/{uuid}/join', 'join')
            ->name('workshops.join')
            ->where('uuid', '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}');
        Route::post('/workshops/join', 'joinSession')->name('workshops.join-session');
        Route::post('/workshops/leave', 'leaveSession')->name('workshops.leave-session');
    });

    Route::name('stripe.')->prefix('stripe')->controller(StripeController::class)->group(function () {
        Route::post('/checkout-workshop/{uuid}', 'checkoutWorkshop')->name('checkout.workshop');
        Route::post('/checkout-subscription/{uuid}', 'checkoutSubscription')->name('checkout.subscription');
        Route::get('/success', 'success')->name('success');
        Route::get('/cancel', 'cancel')->name('cancel');
    });

    Route::get('/get-started/{uuid}', [WorkplaceServiceController::class, 'show'])->name('get.started');
});
