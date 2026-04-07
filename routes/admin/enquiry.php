<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EnquiryController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix("enquiries")->group(
    function () {
        Route::get('/', [EnquiryController::class, "index"])
            ->name("enquiry.index")
            ->middleware("can:enquiries-list");

        Route::delete("delete/{enquiryUuid}", [EnquiryController::class, "delete"])
            ->name("enquiry.delete")
            ->middleware("can:enquiries-delete");

        Route::get("view/{enquiryUuid}", [EnquiryController::class, "view"])
            ->name("enquiry.view")
            ->middleware("can:enquiries-view");

        Route::put("change-status/{enquiryUuid}", [EnquiryController::class, "changeStatus"])
            ->name("enquiry.change-status")
            ->middleware("can:enquiries-change-status");
    }
);
