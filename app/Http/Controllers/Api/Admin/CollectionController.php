<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Collection;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\CollectionRequest;

class CollectionController extends Controller
{
    private const COLLECTION_DIRECTORY = 'collections';

    public function __construct(private FileUploadService $fileUploadService)
    {
    }

    public function index(): JsonResponse
    {
        $collections = Collection::orderBy('id', 'desc')->paginate(10);
        return response()->json([
            "error" => false,
            "message" => "Collections retrieved successfully",
            "data" => $collections,
            'pagination' => [
                'total' => $collections->total(),
                'per_page' => $collections->perPage(),
                'current_page' => $collections->currentPage(),
                'last_page' => $collections->lastPage(),
            ],
        ]);
    }

    public function store(CollectionRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = null;
            // handle image upload if exists
            if ($request->hasFile('cover')) {
                $path = $this->fileUploadService->upload(
                    $request->file('cover'),
                    self::COLLECTION_DIRECTORY
                );
            }

            $data['slug'] = Str::slug($data['name']['en']);
            $data['cover'] = $path;
            $collection = Collection::create($data);

            return response()->json([
                "error" => false,
                "message" => "Collection created successfully",
                "data" => $collection
            ], 201);
        } catch (\Throwable $e) {
            Log::error("Error creating collection : " . $e->getMessage());
            return response()->json([
                "error" => true,
                "message" => "Failed to create collection"
            ], 500);
        }
    }

    public function show(Collection $collection): JsonResponse
    {
        return response()->json([
            "error" => false,
            "message" => "Collection retrieved successfully",
            "data" => $collection
        ]);
    }

    public function update(CollectionRequest $request, Collection $collection): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = $collection->cover; 

            // handle image upload if exists
            if ($request->hasFile('cover')) {
                $path = $this->fileUploadService->upload(
                    $request->file('cover'),
                    self::COLLECTION_DIRECTORY,
                    $path
                );
            }

            $data['cover'] = $path;
            $collection->update($data);
            $collection->refresh();

            return response()->json([
                "error" => false,
                "message" => "Collection updated successfully",
                "data" => $collection
            ], 201);
        } catch (\Throwable $e) {
            Log::error("Error updating collection : " . $e->getMessage());
            return response()->json([
                "error" => true,
                "message" => "Failed to update collection"
            ], 500);
        }
    }

    public function destroy(Collection $collection): JsonResponse
    {
        // delete cover image if exists
        if ($collection->cover) {
            $this->fileUploadService->delete($collection->cover);
        }
        
        $collection->delete();

        return response()->json([
            "error" => false,
            "message" => "Collection deleted successfully"
        ], 200);
    }
}
