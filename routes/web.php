<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

//DEFAULT ROUTE
Route::get('/', function () {
    $lang = App::getLocale() ?? 'my';
    return redirect("/$lang/");
});

//Define a closure to handle language routes
$defineRoutes = function ($lang) {
    Route::prefix($lang)->group(function () use ($lang) {

        //HOME
        Route::get('/', [HomeController::class, 'index'])->name("$lang.home");
        //PRODUCTS
        Route::group(['prefix' => '/products'], function () use ($lang){
            Route::get('/', [ProductController::class, 'index'])->name("$lang.products.index");
            Route::get('/detail/{id}', [ProductController::class, 'detail'])->name("$lang.products.detail");
            Route::get('/filter/{type}', [ProductController::class, 'showByType'])->name("$lang.products.type.show");
        });
        Route::get('collections/{collection}', [ProductController::class, 'showByCollection'])->name("$lang.collections.show");

        //CUSTOM CATEGORIES
        Route::get('categories/{category}', [ProductController::class, 'showByCategory'])->name("$lang.products.category.show");

        //BLOGS
        Route::group(['prefix' => '/blogs'], function () use ($lang){
            Route::get('/', [BlogController::class, 'index'])->name("$lang.blogs.index");
            Route::get('/detail/{id}', [BlogController::class, 'detail'])->name("$lang.blogs.detail");
            Route::get('/collections/{collection}', [BlogController::class, 'show'])->name("$lang.blogs.show");
            Route::get('/video', [BlogController::class, 'showVideoBlog'])->name("$lang.blogs.mediatype.show");
        });

        //CONTACTS
        Route::get('/contact', [ContactController::class, 'index'])->name("$lang.contact");

        //ABOUT US
        Route::get('/aboutus', [AboutUsController::class, 'index'])->name("$lang.aboutus");
    });
};

$defineRoutes('my');
$defineRoutes('en');

Route::get('/locale/{lang}', [LocalizationController::class, 'setLocale']);

//AUTH
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
