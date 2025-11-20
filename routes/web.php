<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndiceController;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

Route::get('/viaggi', [IndiceController::class, 'viaggi'])->name('viaggi');

Route::get('/viaggi/{id}', [IndiceController::class, 'travel'])->name('travel');
