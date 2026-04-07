<?php declare(strict_types=1);
// routes/frontend/notification.php

use App\Http\Controllers\Web\Notification\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Notification Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/notifications/{uuid}', [NotificationController::class, 'handleRedirect'])
         ->name('notifications.read-and-redirect');
});
