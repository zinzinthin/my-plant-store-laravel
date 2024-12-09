<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductType;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(){
        $types = ProductType::all();
        $products = Product::all();
        return view("home",compact('types','products'));
    }
}
