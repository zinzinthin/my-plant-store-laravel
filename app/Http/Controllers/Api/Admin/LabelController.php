<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Label;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LabelRequest;

class LabelController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Label::all();
        return response()->json([
            'error' => false,
            'message' => 'Labels retrieved successfully',
            'data' => $data
        ]);
    }

    public function store(LabelRequest $request): JsonResponse
    {
        $data = $request->validated();
        $label = Label::create($data);

        return response()->json([
            'error' => false,
            'message' => 'Label created successfully',
            'data' => $label
        ], 201);
    }

    public function show(Label $label): JsonResponse
    {
        return response()->json([
            'error' => false,
            'message' => 'Label retrieved successfully',
            'data' => $label
        ]);
    }

    public function update(LabelRequest $request, Label $label): JsonResponse
    {
        $data = $request->validated();
        $label->update($data);

        return response()->json([
            'error' => false,
            'message' => 'Label updated successfully',
            'data' => $label
        ], 200);
    }

    public function destroy(Label $label): JsonResponse
    {
        $label->delete();

        return response()->json([
            'error' => false,
            'message' => 'Label deleted successfully'
        ], 200);
    }
}
