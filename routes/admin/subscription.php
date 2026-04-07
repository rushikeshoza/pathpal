<?php

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix('subscriptions')->group(
    function () {
        Route::get('/', [SubscriptionController::class, 'index'])
            ->name('subscriptions.index')
            ->middleware('can:subscriptions-list');

        Route::get('create', [SubscriptionController::class, 'create'])
            ->name('subscriptions.create')
            ->middleware('can:subscriptions-create');

        Route::post('store', [SubscriptionController::class, 'store'])
            ->name('subscriptions.store')
            ->middleware('can:subscriptions-create');

        Route::get('edit/{subscriptionUuid}', [SubscriptionController::class, 'edit'])
            ->name('subscriptions.edit')
            ->middleware('can:subscriptions-update');

        Route::post('update/{subscriptionUuid}', [SubscriptionController::class, 'update'])
            ->name('subscriptions.update')
            ->middleware('can:subscriptions-update');

        Route::delete('delete/{subscriptionUuid}', [SubscriptionController::class, 'delete'])
            ->name('subscriptions.delete')
            ->middleware('can:subscriptions-delete');

        Route::get('view/{subscriptionUuid}', [SubscriptionController::class, 'view'])
            ->name('subscriptions.view')
            ->middleware('can:subscriptions-view');

        Route::put("change-status/{subscriptionUuid}", [SubscriptionController::class, "changeStatus"])
            ->name("subscriptions.change-status")
            ->middleware("can:subscriptions-change-status");
    }
);
