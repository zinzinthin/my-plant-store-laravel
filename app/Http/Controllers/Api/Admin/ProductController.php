<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Services\ProductService;
use App\Models\Product;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);
        $products = $this->service->paginate($perPage, ['images','tags','category','type','lifespan','size','discount','collection']);
        return response()->json($products);
    }

    public function store(ProductRequest $request)
    {
        $product = $this->service->create($request->validated());
        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        $product->load(['images','tags','category','type','lifespan','size','discount','collection']);
        return response()->json($product);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $updated = $this->service->update($product->id, $request->validated());
        if (!$updated) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        return response()->json($updated);
    }

    public function destroy(Product $product)
    {
        $this->service->delete($product->id);
        return response()->json(null, 204);
    }
}
