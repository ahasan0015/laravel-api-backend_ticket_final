<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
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
