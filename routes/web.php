<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

Route::get('/trips', [TripController::class, 'index'])->name('trips.index');

Route::get('/trips/detail/{id}', [TripController::class, 'detail'])->name('trips.detail');
