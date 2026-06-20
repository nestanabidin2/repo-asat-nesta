<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\VehicleController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/Locations', LocationController::class);
Route::resource('/Vehicle', VehicleController::class);