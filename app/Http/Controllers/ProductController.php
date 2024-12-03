<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        return view("products.index");
    }

    public function show($collection){
        return view('products.index',compact('collection'));
    }

    public function detail($id){
        return view("products.detail",compact('id'));
    }
}
