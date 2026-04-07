<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CountryController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix("countries")->group(
    function () {
        Route::get('/', [CountryController::class, "index"])
            ->name("countries.index")
            ->middleware("can:countries-list");

        Route::post("store", [CountryController::class, "store"])
            ->name("countries.store")
            ->middleware("can:countries-create");

        Route::get("create", [CountryController::class, "create"])
            ->name("countries.create")
            ->middleware("can:countries-create");

        Route::get("edit/{countryUuid}", [CountryController::class, "edit"])
            ->name("countries.edit")
            ->middleware("can:countries-update");

        Route::post("update/{countryUuid}", [CountryController::class, "update"])
            ->name("countries.update")
            ->middleware("can:countries-update");

        Route::put("change-status/{countryUuid}", [CountryController::class, "changeStatus"])
            ->name("countries.change-status")
            ->middleware("can:countries-change-status");

        Route::delete("delete/{countryUuid}", [CountryController::class, "delete"])
            ->name("countries.delete")
            ->middleware("can:countries-delete");
    }
);
