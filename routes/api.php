<?php

use App\Http\Controllers\Api\MenuApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('menus', MenuApiController::class)->names('api.menus');
