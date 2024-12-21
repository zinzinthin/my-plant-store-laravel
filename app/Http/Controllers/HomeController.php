<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Models\ProductType;
use App\Models\Product;
use App\Models\Collection;
use App\Models\Discount;

class HomeController extends Controller
{
    public function index()
    {

        $banners = Banner::all();
        $collections = Collection::all();
        $types = ProductType::all();

        $products = Product::activeItems()
            ->where('pre_order', false)
            ->get();

        $discountproducts = Product::activeItems()
            ->has('discount')
            ->with('discount')
            ->inRandomOrder()
            ->get();

        $preorderproducts = Product::activeItems()
            ->where('pre_order', true)
            ->get();

        return view("home", compact('banners', 'collections', 'types', 'products', 'discountproducts', 'preorderproducts'));
    }
}
