<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\TypeRequest;
use App\Http\Controllers\Controller;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $data = Type::all();
        return response()->json([
            "error" => false,
            "message" => "Types retrieved successfully",
            "data" => $data
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TypeRequest $request)
    {
        $data = $request->validated();
        $type = Type::create($data);
        return response()->json([
            "error" => false,
            "message" => "Type created successfully",
            "data" => $type
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Type $type)
    {
        return response()->json([
            "error" => false,
            "message" => "Type retrieved successfully",
            "data" => $type
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TypeRequest $request, Type $type)
    {
        $data = $request->validated();
        $type->update($data);
        return response()->json([
            "error" => false,
            "message" => "Type updated successfully",
            "data" => $type
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Type $type)
    {
        $type->delete();
        return response()->json([
            "error" => false,
            "message" => "Type deleted successfully"
        ], 200);
    }
}
