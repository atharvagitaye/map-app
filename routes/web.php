<?php

use App\Http\Controllers\RestaurantController;

Route::get('/', [RestaurantController::class, 'index']);
Route::post('/search', [RestaurantController::class, 'search'])->name('restaurants.search');
