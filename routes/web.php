<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

//home
Route::get('/',[HomeController::class,'index'])->name('home.index');

//shop
Route::get('/shop',[ShopController::class,'index'])->name('shop.index');