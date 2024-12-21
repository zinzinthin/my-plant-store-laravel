<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Collection;
use App\Models\Lifespan;
use App\Models\ProductType;
use App\Models\Size;

class ProductController extends Controller
{
    public function index()
    {
        $data = Product::activeItems()->where('pre_order', false);
        $total = $data->count();
        $products = $data->paginate(9);

        return $this->bindView($total, $products);
    }

    public function showByCategory(Category $category)
    {
        $data = $category->products()
            ->where('status', true)
            ->where('pre_order', false);

        $total = count($data->get());
        $products = $data->paginate(9);
        $breadcurmb = $category->name;

        return $this->bindView($total, $products, $breadcurmb);
    }

    public function showByCollection(Collection $collection)
    {

        $data = $collection->products()
            ->where('status', true)
            ->where('pre_order', false);

        $total = count($data->get());
        $products = $data->paginate(9);
        $breadcurmb = $collection->name;
        
        return $this->bindView($total, $products, $breadcurmb);
    }

    public function detail($id)
    {

        $product = Product::find($id);

        return view("products.detail", compact('product'));
    }

    private function bindView($total, $products, $breadcurmb = 'All')
    {
        //sidebar
        $subcategories = Category::doesntHave('subcategories')->get();
        $lifespans = Lifespan::all();
        $sizes = Size::all();
        $planttypes = ProductType::all();
        return view("products.index", compact('subcategories', 'lifespans', 'sizes', 'planttypes', 'total', 'products', 'breadcurmb'));
    }
}
