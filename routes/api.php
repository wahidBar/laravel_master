<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\ProductController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:api'])->group(function () {

    // Route::get('/profile', [UserApiController::class, 'profile']);

    Route::middleware(['apiRole:api-user'])->group(function () {

    });
});
