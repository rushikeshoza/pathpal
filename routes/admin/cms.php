<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CmsController;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
->prefix("cms")->group(
    function () {
        Route::get('/', [CmsController::class, "index"])
            ->name("cms.index")
            ->middleware("can:cms-list");

        Route::post("store", [CmsController::class, "store"])
            ->name("cms.store")
            ->middleware("can:cms-create");

        Route::get("create", [CmsController::class, "create"])
            ->name("cms.create")
            ->middleware("can:cms-create");

        Route::get("edit/{cmsUuid}", [CmsController::class, "edit"])
            ->name("cms.edit")
            ->middleware("can:cms-update");

        Route::get("view/{cmsUuid}", [CmsController::class, "view"])
            ->name("cms.view")
            ->middleware("can:cms-view");

        Route::post("update/{cmsUuid}", [CmsController::class, "update"])
            ->name("cms.update")
            ->middleware("can:cms-update");

        Route::put("change-status/{cmsUuid}", [CmsController::class, "changeStatus"])
            ->name("cms.change-status")
            ->middleware("can:cms-change-status");

        Route::delete("delete/{cmsUuid}", [CmsController::class, "delete"])
            ->name("cms.delete")
            ->middleware("can:cms-delete");
    }
);
