<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\StateController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)->prefix("states")->group(
    function () {
        Route::get('/', [StateController::class, "index"])
            ->name("states.index")
            ->middleware("can:states-list");

        Route::get("create", [StateController::class, "create"])
            ->name("states.create")
            ->middleware("can:states-create");

        Route::post("store", [StateController::class, "store"])
            ->name("states.store")
            ->middleware("can:states-create");

        Route::get("edit/{stateUuid}", [StateController::class, "edit"])
            ->name("states.edit")
            ->middleware("can:states-update");

        Route::post("update/{stateUuid}", [StateController::class, "update"])
            ->name("states.update")
            ->middleware("can:states-update");

        Route::put("change-status/{stateUuid}", [StateController::class, "changeStatus"])
            ->name("states.change-status")
            ->middleware("can:states-change-status");

        Route::delete("delete/{stateUuid}", [StateController::class, "delete"])
            ->name("states.delete")
            ->middleware("can:states-delete");

        Route::get("get-states/{countryUuid}", [StateController::class, "getStatesFromCountry"])
            ->name("states.get-states");
    }
);
