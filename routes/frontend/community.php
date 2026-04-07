<?php

use App\Http\Controllers\Web\BlockReportController;
use App\Http\Controllers\Web\CommunityController;
use App\Http\Controllers\Web\ConnectionsController;
use App\Http\Controllers\Web\DirectMessageController;
use App\Http\Controllers\Web\PushController;
use App\Http\Controllers\Web\YourLikesController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:web')->group(function () {
    Route::controller(DirectMessageController::class)->group(function () {
        Route::get('/dm/conversations/list', 'conversations')->name('dm.conversations.list');
        Route::post('/dm/attachments/initiate', 'initiateAttachmentUpload')->name('dm.attachments.initiate');
        Route::post('/dm/attachments/complete', 'completeAttachmentUpload')->name('dm.attachments.complete');
        Route::post('/dm/send', 'store')->name('dm.send');
        Route::get('/dm/unread/count', 'unreadCount')->name('dm.unread');
        Route::post('/dm/status', 'updateStatus')->name('dm.status');
        Route::post('/dm/seen', 'markSeen')->name('dm.seen');
        Route::get('/dm/{user}/latest', 'latest')->name('dm.latest');
        Route::get('/dm/{user}/history', 'history')->name('dm.history');
        Route::get('/dm/{user}', 'show')->name('dm.show');
    });

    Route::post('/push/subscribe', [PushController::class, 'subscribe']);
    Route::post('/push/unsubscribe', [PushController::class, 'unsubscribe']);

    Route::name('community.')->prefix('community')->group(function () {
        Route::redirect('/conversion', '/community/conversations');
        Route::get('/conversations', [DirectMessageController::class, 'index'])->name('conversations');
        Route::get('/suggested-profiles', [CommunityController::class, 'suggestedProfiles'])->name('suggested.profiles');
        Route::get('/profile/{user}', [CommunityController::class, 'profileDetails'])->name('profile.details');
        Route::post('/hide-profile', [CommunityController::class, 'hideProfile'])->name('hide-profile');

        Route::get('/your-likes', [YourLikesController::class, 'index'])->name('your-likes');
        Route::post('/like', [YourLikesController::class, 'store'])->name('like');
        Route::post('/unlike', [YourLikesController::class, 'destroy'])->name('unlike');

        Route::get('/connections', [ConnectionsController::class, 'index'])->name('connections');

        Route::post('/block', [BlockReportController::class, 'block'])->name('block');
        Route::delete('/block/{user}', [BlockReportController::class, 'unblock'])->name('unblock');
        Route::post('/report', [BlockReportController::class, 'report'])->name('report');
    });
});
