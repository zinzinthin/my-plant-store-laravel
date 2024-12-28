<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

Route::get('locale/{lang}',[LocalizationController::class,'setLocale']);

//HOME
Route::get('/',[HomeController::class,'index'])->name('home');

//PRODUCTS
Route::group(['prefix' => '/products'],function(){
    Route::get('/',[ProductController::class,'index'])->name('products.index');
    Route::get('/detail/{id}',[ProductController::class,'detail'])->name('products.detail');
    Route::get('/filter/{type}',[ProductController::class,'showByType'])->name('products.type.show'); 
});
Route::get('collections/{collection}',[ProductController::class,'showByCollection'])->name('collections.show');

//CUSTOM CATEGORIES
Route::get('categories/{category}',[ProductController::class,'showByCategory'])->name('products.category.show');

//BLOGS
Route::group(['prefix' => '/blogs'],function(){
    Route::get('/',[BlogController::class,'index'])->name('blogs.index');
    Route::get('/detail/{id}',[BlogController::class,'detail'])->name('blogs.detail');
    Route::get('/collections/{collection}',[BlogController::class,'show'])->name('blogs.show');
    Route::get('/video',[BlogController::class,'showVideoBlog'])->name('blogs.mediatype.show');
});

//CONTACTS
Route::get('/contact',[ContactController::class,'index'])->name('contact');

//ABOUT US
Route::get('/aboutus',[AboutUsController::class,'index'])->name('aboutus');
