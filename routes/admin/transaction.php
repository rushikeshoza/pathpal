<?php declare(strict_types=1);

use App\Enums\AdminEnum;
use App\Http\Controllers\Admin\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix('transactions')->group(
    function () {
        Route::get('/', [TransactionController::class, 'index'])
            ->name('transactions.index')
            ->middleware('can:subscriptions-list');

        Route::get('/export', [TransactionController::class, 'export'])
            ->name('transactions.export')
            ->middleware('can:subscriptions-list');
    }
);
