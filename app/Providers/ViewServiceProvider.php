<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //Share categories with all views 
        View::composer('*',function ($view){
            $categories = Category::whereNull('parent_id')->with('subcategories')->get();
            $view->with('categories',$categories);
        });
    }
}
