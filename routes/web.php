<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

Route::get('locale/{lang}',[LocalizationController::class,'setLocale']);

//home
Route::get('/',[HomeController::class,'index'])->name('home');

//shop
Route::get('/shop',[ShopController::class,'index'])->name('shop.index');

//blog
Route::get('/blog',[BlogController::class,'index'])->name('blog.index');

//contact
Route::get('/contact',[ContactController::class,'index'])->name('contact');

//about us
Route::get('/aboutus',[AboutUsController::class,'index'])->name('aboutus');



