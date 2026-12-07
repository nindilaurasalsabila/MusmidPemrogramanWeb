<?php

use App\Http\Controllers\CanteenController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CanteenController::class, 'index'])->name('home');
Route::get('/menu/{key}', [CanteenController::class, 'show'])->name('menu.show');

Route::resource('menus', MenuController::class)->except(['show']);
