<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Models\Type;
use App\Models\Product;
use App\Models\Collection;
use App\Models\Blog;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{

    public function index()
    {
        $collections = Collection::all();
        $types = Type::all();
        $banners = Banner::getActiveBanners();

        $discountproducts = Product::activeItems()
            ->has('discount') //discount_id not null
            ->with('discount') //join table
            ->inRandomOrder()
            ->get();

        $preorderproducts = Product::activeItems()
            ->where('pre_order', true)
            ->get();

        $latestblogs = Blog::where('status', 1)->inRandomOrder()->take(rand(6, 15))->get();

        return view("home", compact('banners', 'collections', 'types', 'discountproducts', 'preorderproducts', 'latestblogs'));
    }
}
