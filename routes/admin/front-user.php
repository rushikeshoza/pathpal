<?php

use App\Enums\AdminEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FrontUserAdminUserController;
use App\Http\Controllers\Admin\FrontUserController;
use App\Http\Controllers\Admin\FrontUserStateController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CityController;
use App\Routing\FrontUserRouteMiddleware;

Route::middleware(AdminEnum::AdminAuthMiddlewareName->value)
    ->prefix('users')->group(
        function () {
            Route::get('/', [FrontUserController::class, 'index'])
                ->name('front-users.index')
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_LIST);
            Route::get('edit/{userUuid}', [FrontUserController::class, 'edit'])
                ->name('front-users.edit')
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_UPDATE);
            // GET on update URL (bookmark / refresh / open in new tab) → send users to the edit form.
            Route::get('update/{userUuid}', [FrontUserController::class, 'redirectUpdateGet'])
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_UPDATE);
            Route::post('update/{userUuid}', [FrontUserController::class, 'update'])
                ->name('front-users.update')
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_UPDATE);
            Route::delete('delete/{userUuid}', [FrontUserAdminUserController::class, 'delete'])
                ->name('front-users.delete')
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_DELETE);
            Route::get('view/{userUuid}', [FrontUserController::class, 'view'])
                ->name('front-users.view')
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_VIEW);
            Route::get('change-password/{userUuid}', [FrontUserAdminUserController::class, 'showChangePassword'])
                ->name('front-users.change-password')
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_CHANGE_PASSWORD);
            Route::put("change-status/{userUuid}", [FrontUserStateController::class, "changeStatus"])
                ->name("front-users.change-status")
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_CHANGE_STATUS);
            Route::put('block/{userUuid}', [FrontUserStateController::class, 'block'])
                ->name('front-users.block')
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_CHANGE_STATUS);
            Route::post('change-password/{userUuid}', [FrontUserAdminUserController::class, 'changePassword'])
                ->middleware(FrontUserRouteMiddleware::CAN_FRONT_USERS_CHANGE_PASSWORD);
            Route::get('front-users/export', [FrontUserController::class, 'export'])
                ->name('front-users.export');
            Route::get('front-users/get-states/{countryId}', [StateController::class, 'getStatesFromCountry'])
                ->name('front-users.get-states');
            Route::get('front-users/get-cities/{stateUuid}', [CityController::class, 'getCitiesFromState'])
                ->name('front-users.get-cities');
        }
    );
