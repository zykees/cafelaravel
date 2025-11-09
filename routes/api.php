<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\BookingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Address routes
Route::get('/provinces/{province_id}/districts', [\App\Http\Controllers\Frontend\BookingController::class, 'getDistricts']);
Route::get('/districts/{district_id}/sub-districts', [\App\Http\Controllers\Frontend\BookingController::class, 'getSubDistricts']);
