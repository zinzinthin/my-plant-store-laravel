<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\AdminAuthController;

// Auth routes for Admin
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::post('register', [AdminAuthController::class, 'register']);
        Route::post('login', [AdminAuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AdminAuthController::class, 'logout']);
            Route::get('me', [AdminAuthController::class, 'me']);
        });
    });

// Admin management routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth:sanctum')
    ->group(function () {

        foreach (glob(__DIR__ . '/api/admin/*.php') as $filename) {
            require $filename;
        }
    });