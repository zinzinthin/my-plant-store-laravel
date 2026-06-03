<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\AdminController;

Route::put('{admin}', [AdminController::class, 'update']);
Route::patch('{admin}/toggle-active', [AdminController::class, 'toggleActive']);
Route::delete('{admin}', [AdminController::class, 'destroy']);

