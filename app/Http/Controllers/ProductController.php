<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $products = Product::paginate(9);
        return view("products.index",compact("products"));
    }

    public function show($collection){
        return view('products.index',compact('collection'));
    }

    public function detail($id){
        $product = Product::find($id);
        return view("products.detail",compact('product'));
    }
}
