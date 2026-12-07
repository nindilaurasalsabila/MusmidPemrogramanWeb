<?php

use App\Http\Controllers\CanteenController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CanteenController::class, 'index'])->name('home');
Route::get('/menu/{key}', [CanteenController::class, 'show'])->name('menu.show');
