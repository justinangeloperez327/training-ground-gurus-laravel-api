<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\StripeController;

Route::get('/test', function () {
    return 'test';
});

// authentication
Route::post('login', LoginController::class);
Route::post('register', RegisterController::class);



Route::middleware('auth:sanctum')->group(function() {
    Route::post('logout', LogoutController::class);
    Route::get('/profile', ProfileController::class);
    Route::apiResource('rooms', RoomController::class);

    Route::post('checkout', [StripeController::class, 'checkout']);
    Route::get('success', [StripeController::class, 'success']);
});

