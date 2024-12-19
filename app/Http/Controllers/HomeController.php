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
    public function index(){
        $banners = Banner::all();
        $collections = Collection::all();
        $types = ProductType::all();
        $products = Product::all();
        $discountproducts = Product::has('discount')->with('discount')->inRandomOrder()->get();
        return view("home",compact('banners','collections','types','products','discountproducts'));
        
    }
}
