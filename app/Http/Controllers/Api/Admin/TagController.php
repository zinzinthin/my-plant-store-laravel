<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\TagRequest;

class TagController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Tag::all();
        return response()->json([
            'error' => false,
            'message' => 'Tags retrieved successfully',
            'data' => $data
        ]);
    }

    public function store(TagRequest $request): JsonResponse
    {
        $data = $request->validated();
        $tag = Tag::create($data);

        return response()->json([
            'error' => false,
            'message' => 'Tag created successfully',
            'data' => $tag
        ], 201);
    }

    public function show(Tag $tag): JsonResponse
    {
        return response()->json([
            'error' => false,
            'message' => 'Tag retrieved successfully',
            'data' => $tag
        ]);
    }

    public function update(TagRequest $request, Tag $tag): JsonResponse
    {
        $data = $request->validated();
        $tag->update($data);

        return response()->json([
            'error' => false,
            'message' => 'Tag updated successfully',
            'data' => $tag
        ], 200);
    }

    public function destroy(Tag $tag): JsonResponse
    {
        $tag->delete();

        return response()->json([
            'error' => false,
            'message' => 'Tag deleted successfully'
        ], 200);
    }
}
