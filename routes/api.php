<?php

use App\Http\Controllers\Api\AirlineController;
use App\Http\Controllers\Api\AirportController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FlightBookingController;
use App\Http\Controllers\Api\FlightSearchController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::post('/register', [ApiController::class, 'register']);
// Route::post('/login', [AuthController::class, 'login']);

Route::get('/test', function(){
    return '<h1> Api is working</h1>';
});

// Route::post('/register',[AuthController::class,'register']);

Route::apiResource('/user', UserController::class);
Route::apiResource('/roles', RoleController::class);
Route::apiResource('/airlines',AirlineController::class);
Route::apiResource('/airports', AirportController::class);
//flight booking controller
Route::get('/flight/{id}/booking', [FlightBookingController::class, 'show']);
Route::post('/flight/{id}/booking', [FlightBookingController::class, 'store']);
//flight search controller
Route::get('/flight-search', [FlightSearchController::class, 'index']);
Route::post('/flight-search', [FlightSearchController::class, 'search']);
