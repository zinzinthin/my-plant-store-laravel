<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Models\Type;
use App\Models\Product;
use App\Models\Collection;
use App\Models\Discount;

class HomeController extends Controller
{
    public function index()
    {

        $banners = Banner::all();
        $collections = Collection::all();
        $types = Type::all();

        $discountproducts = Product::activeItems()
            ->has('discount') //discount_id not null
            ->with('discount') //join table
            ->inRandomOrder()
            ->get();

        $preorderproducts = Product::activeItems()
            ->where('pre_order', true)
            ->get();

        return view("home", compact('banners', 'collections', 'types', 'discountproducts', 'preorderproducts'));
    }
}
