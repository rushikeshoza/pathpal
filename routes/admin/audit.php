<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuditController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix("audit")->group(
    function () {
        Route::get('/', [AuditController::class, "index"])->name("audits.index")->middleware("can:audits-list");
    }
);
