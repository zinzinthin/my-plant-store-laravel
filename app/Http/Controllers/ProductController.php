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
        
        return view("products.index",compact('total','products'));
    }

    public function showByCategory(Category $category){
        
        $data = $category->products();

        $total = count($data->get());
        $products = $data->paginate(9);
        
        return view('products.index',compact('total','products'));
    }

    public function showByCollection(Collection $collection){
       
        $data = $collection->products();
        $total = count($data->get());
        $products = $data->paginate(9);

        return view('products.index',compact('total','products'));
    }

    public function detail($id){
       
        $product = Product::find($id);
        
        return view("products.detail",compact('product'));
    }
}
