<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

//home
Route::get('/',[HomeController::class,'index'])->name('home');

//products
Route::group(['prefix' => '/products'],function(){
    Route::get('/',[ProductController::class,'index'])->name('products.index');
    Route::get('/detail/{id}',[ProductController::class,'detail'])->name('products.detail');
    Route::get('/{category}',[ProductController::class,'show'])->name('products.show');
});

//collections
Route::group(['prefix' => '/collections'],function(){
    Route::get('/{collection_name}',[ProductController::class,'show'])->name('collections.show');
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