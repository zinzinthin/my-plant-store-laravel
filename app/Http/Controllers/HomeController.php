<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductType;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(){
        $categories = Category::all();
        $types = ProductType::all();
        $products = Product::all();
        return view("home",compact('categories','types','products'));
        
    }
}
