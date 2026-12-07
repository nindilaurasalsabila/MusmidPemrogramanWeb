<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('jwt.auth')->group(function () {
    Route::apiResource('menus', MenuApiController::class)->names('api.menus');
});
