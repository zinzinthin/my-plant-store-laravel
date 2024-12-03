<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

//home
Route::get('/',[HomeController::class,'index'])->name('home');

//products
Route::group(['prefix' => '/products'],function(){
    Route::get('/',[ProductController::class,'index'])->name('products.index');
    Route::get('/detail/{id}',[ProductController::class,'detail'])->name('products.detail');
    Route::get('/list/{collection_name}',[ProductController::class,'show'])->name('products.collection');
});


//blogs
Route::group(['prefix' => '/blogs'],function(){
    Route::get('/',[BlogController::class,'index'])->name('blogs.index');
    Route::get('/detail/{id}',[BlogController::class,'detail'])->name('blogs.detail');
});


//contact
Route::get('/contact',[ContactController::class,'index'])->name('contact');

//about us
Route::get('/aboutus',[AboutUsController::class,'index'])->name('aboutus');