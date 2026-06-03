<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\DiscountRequest;

class DiscountController extends Controller
{
    public function index(): JsonResponse
    {
        $discounts = Discount::orderBy('id', 'desc')->paginate(10);
        return response()->json([
            "error" => false,
            "message" => "Discounts retrieved successfully",
            "data" => $discounts,
            "pagination" => [
                "total" => $discounts->total(),
                "per_page" => $discounts->perPage(),
                "current_page" => $discounts->currentPage(),
                "last_page" => $discounts->lastPage(),
            ]
        ]);
    }

    public function store(DiscountRequest $request): JsonResponse
    {
        $data = $request->validated();
        $discount = Discount::create($data);
        return response()->json([
            "error" => false,
            "message" => "Discount created successfully",
            "data" => $discount
        ], 201);
    }

    public function show(Discount $discount): JsonResponse
    {
        return response()->json([
            "error" => false,
            "message" => "Discount retrieved successfully",
            "data" => $discount
        ]);
    }

    public function update(DiscountRequest $request, Discount $discount): JsonResponse
    {
        $discount->update($request->validated());
        return response()->json([
            "error" => false,
            "message" => "Discount updated successfully",
            "data" => $discount
        ]);
    }

    public function destroy(Discount $discount): JsonResponse
    {
        $discount->delete();
        return response()->json([
            "error" => false,
            "message" => "Discount deleted successfully"
        ], 200);
    }
}
