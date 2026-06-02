<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    private const LOGO_DIRECTORY = 'categories';

    public function __construct(private FileUploadService $fileUploadService)
    {
    }

    public function index(): JsonResponse
    {
        $categories = Category::orderBy('id', 'desc')->paginate(10);
        return response()->json([
            "error" => false,
            "message" => "Categories retrieved successfully",
            "data" => $categories,
            'pagination' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ]
        ]);
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = null;

            // Handle logo upload if present
            if ($request->hasFile('logo')) {
                $path = $this->fileUploadService->upload(
                    $request->file('logo'),
                    self::LOGO_DIRECTORY,
                );
            }

            $data['slug'] = Str::slug($data['name']['en']);
            $data['logo'] = $path;

            $category = Category::create($data);
            return response()->json([
                "error" => false,
                "message" => "Category created successfully",
                "data" => $category
            ], 201);

        } catch (\Throwable $e) {
            Log::error("Failed to create category: " . $e->getMessage());
            return response()->json([
                "error" => true,
                "message" => "Failed to create category: "
            ], 500);
        }
    }

    public function show(Category $category): JsonResponse
    {
        return response()->json([
            "error" => false,
            "message" => "Category retrieved successfully",
            "data" => $category
        ]);
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = $category->logo;

            // Handle logo upload if present
            if ($request->hasFile('logo')) {
                $path = $this->fileUploadService->upload(
                    $request->file('logo'),
                    self::LOGO_DIRECTORY,
                    $path
                );
            }

            $data['logo'] = $path;

            $category->update($data);
            $category->refresh();

            return response()->json([
                "error" => false,
                "message" => "Category updated successfully",
                "data" => $category
            ], 200);

        } catch (\Throwable $e) {
            Log::error("Failed to update category: " . $e->getMessage());
            return response()->json([
                "error" => true,
                "message" => "Failed to update category: "
            ], 500);
        }

    }

    public function destroy(Category $category): JsonResponse
    {
        // Delete logo file if exists
        if ($category->logo) {
            $this->fileUploadService->delete($category->logo);
        }

        $category->delete();

        return response()->json([
            "error" => false,
            "message" => "Category deleted successfully"
        ], 200);
    }
}
