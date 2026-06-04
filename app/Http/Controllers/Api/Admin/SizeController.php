<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SizeRequest;
use App\Models\Size;

class SizeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Size::orderBy('id','desc')->paginate(10);
        return response()->json([
            "error" => false,
            "message" => "Sizes retrieved successfully",
            "data" => $items,
            "pagination" => [
                "total" => $items->total(),
                "per_page" => $items->perPage(),
                "current_page" => $items->currentPage(),
                "last_page" => $items->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SizeRequest $request)
    {
        $data = $request->validated();
        $size = Size::create($data);
        return response()->json([
            "error" => false,
            "message" => "Size created successfully",
            "data" => $size
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Size $size)
    {
        return response()->json([
            "error" => false,
            "message" => "Size retrieved successfully",
            "data" => $size
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SizeRequest $request, Size $size)
    {
        $size->update($request->validated());
        return response()->json([
            "error" => false,
            "message" => "Size updated successfully",
            "data" => $size
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Size $size)
    {
        $size->delete();
        return response()->json([
            "error" => false,
            "message" => "Size deleted successfully"
        ], 200);
    }
}
