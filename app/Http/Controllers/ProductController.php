<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Collection;

class ProductController extends Controller
{
    public function index(){
        
        $total = Product::count();
        $products = Product::paginate(9);
        $status = "All";
        return view("products.index",compact('total','products','status'));
    }

    public function showByCategory(Category $category){
        
        $data = $category->products();

        $total = count($data->get());
        $products = $data->paginate(9);
        $status = $category->name;
        return view("products.index",compact('total','products','status'));
    }

    public function showByCollection(Collection $collection){
       
        $data = $collection->products();
        $total = count($data->get());
        $products = $data->paginate(9);
        $status = $collection->name;
        return view("products.index",compact('total','products','status'));
    }

    public function detail($id){
       
        $product = Product::find($id);
        
        return view("products.detail",compact('product'));
    }
}
