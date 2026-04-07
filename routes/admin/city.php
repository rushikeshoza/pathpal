<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CityController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix("cities")->group(
    function () {
        Route::get('/', [CityController::class, "index"])
            ->name("cities.index")
            ->middleware("can:cities-list");

        Route::get("create", [CityController::class, "create"])
            ->name("cities.create")
            ->middleware("can:cities-create");

        Route::post("store", [CityController::class, "store"])
            ->name("cities.store")
            ->middleware("can:cities-create");

        Route::get("edit/{cityUuid}", [CityController::class, "edit"])
            ->name("cities.edit")
            ->middleware("can:cities-update");

        Route::post("update/{cityUuid}", [CityController::class, "update"])
            ->name("cities.update")
            ->middleware("can:cities-update");

        Route::put("change-status/{cityUuid}", [CityController::class, "changeStatus"])
            ->name("cities.change-status")
            ->middleware("can:cities-change-status");

        Route::delete("delete/{cityUuid}", [CityController::class, "delete"])
            ->name("cities.delete")
            ->middleware("can:cities-delete");
    }
);
