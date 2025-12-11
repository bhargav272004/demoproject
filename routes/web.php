<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Cookie logout from web
Route::post('/web-logout', [AuthController::class, 'logout'])->name('web.logout');
