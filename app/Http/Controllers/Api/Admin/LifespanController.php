<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Lifespan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LifespanRequest;

class LifespanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $lifespans = Lifespan::orderBy('id','desc')->paginate(10);
        return response()->json([
            "error" => false,
            "message" => "Lifespans retrieved successfully",
            "data" => $lifespans,
            "pagination" => [
                "total" => $lifespans->total(),
                "per_page" => $lifespans->perPage(),
                "current_page" => $lifespans->currentPage(),
                "last_page" => $lifespans->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LifespanRequest $request): JsonResponse
    {
        $data = $request->validated();
        $model = Lifespan::create($data);
        return response()->json([
            "error" => false,
            "message" => "Lifespan created successfully",
            "data" => $model
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $model = Lifespan::findOrFail($id);
        return response()->json([
            "error" => false,
            "message" => "Lifespan retrieved successfully",
            "data" => $model
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LifespanRequest $request, string $id): JsonResponse
    {
        $model = Lifespan::findOrFail($id);
        $model->update($request->validated());
        return response()->json([
            "error" => false,
            "message" => "Lifespan updated successfully",
            "data" => $model
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $model = Lifespan::findOrFail($id);
        $model->delete();
        return response()->json([
            "error" => false,
            "message" => "Lifespan deleted successfully"
        ], 200);
    }
}
