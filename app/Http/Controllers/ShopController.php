<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(){
        return view("shops.index");
    }

    public function detail($id){
        return view("shops.detail",compact('id'));
    }
}
