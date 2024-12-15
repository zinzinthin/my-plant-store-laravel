<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductType;
use App\Models\Product;
use App\Models\Collection;

class HomeController extends Controller
{
    public function index(){
        $collections = Collection::all();
        $types = ProductType::all();
        $products = Product::all();
        return view("home",compact('collections','types','products'));
        
    }
}
