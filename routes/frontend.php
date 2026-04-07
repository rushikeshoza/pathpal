<?php

use Illuminate\Support\Facades\Route;

Route::name('frontend.')->group(function () {
    foreach (glob(__DIR__ . '/frontend/*.php') as $routeFile) {
        require_once $routeFile;
    }
});
