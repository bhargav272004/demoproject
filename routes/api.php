<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile']);

    Route::post('/logout', [AuthController::class, 'logout']);

    // Example protected route
    Route::get('/admin-only', function () {
        return response()->json(['message' => 'Admin allowed']);
    })->middleware('role:admin');
});
