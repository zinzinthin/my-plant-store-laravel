<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $total = Product::count();
        $products = Product::paginate(9);
        return view("products.index",compact('products','total'));
    }

    public function show(Category $category){
        $products = $category->products()->paginate(9);
        $total = count($products);
        return view('products.index',compact('products','total'));
    }

    public function detail($id){
        $product = Product::find($id);
        return view("products.detail",compact('product'));
    }
}
