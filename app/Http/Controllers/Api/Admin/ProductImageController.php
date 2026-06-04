<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductImageRequest;

class ProductImageController extends Controller
{
    private const DIR = 'product_images';

    public function __construct(private FileUploadService $fileUploadService)
    {
    }

    public function index(): JsonResponse
    {
        $items = ProductImage::orderBy('id', 'desc')->paginate(10);
        return response()->json([
            'error' => false,
            'message' => 'Product images retrieved successfully',
            'data' => $items,
            'pagination' => [
                'total' => $items->total(),
                'per_page' => $items->perPage(),
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
            ],
        ]);
    }

    public function store(ProductImageRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = null;

            if ($request->hasFile('image')) {
                $path = $this->fileUploadService->upload(
                    $request->file('image'),
                    self::DIR
                );
            }

            $data['image_url'] = $path;
            $item = ProductImage::create($data);

            return response()->json([
                'error' => false,
                'message' => 'Product image created successfully',
                'data' => $item
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Error creating product image: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Failed to create product image'
            ], 500);
        }
    }

    public function show(ProductImage $productImage): JsonResponse
    {
        return response()->json([
            'error' => false,
            'message' => 'Product image retrieved successfully',
            'data' => $productImage
        ]);
    }

    public function update(ProductImageRequest $request, ProductImage $productImage): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = $productImage->image_url;

            if ($request->hasFile('image')) {
                $path = $this->fileUploadService->upload(
                    $request->file('image'),
                    self::DIR,
                    $path
                );
            }

            $data['image_url'] = $path;
            $productImage->update($data);
            $productImage->refresh();

            return response()->json([
                'error' => false,
                'message' => 'Product image updated successfully',
                'data' => $productImage
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Error updating product image: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Failed to update product image'
            ], 500);
        }
    }

    public function destroy(ProductImage $productImage): JsonResponse
    {
        if ($productImage->image_url) {
            $this->fileUploadService->delete($productImage->image_url);
        }

        $productImage->delete();

        return response()->json([
            'error' => false,
            'message' => 'Product image deleted successfully'
        ], 200);
    }
}
