<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;

class BannerController extends Controller
{
    private const BANNER_DIRECTORY = 'banners';

    public function __construct(private FileUploadService $fileUploadService)
    {
    }

    public function index(): JsonResponse
    {
        $banners = Banner::orderBy('id', 'desc')->paginate(10);
        return response()->json([
            'error' => false,
            'message' => 'Banners retrieved successfully',
            'data' => $banners,
            'pagination' => [
                'total' => $banners->total(),
                'per_page' => $banners->perPage(),
                'current_page' => $banners->currentPage(),
                'last_page' => $banners->lastPage(),
            ],
        ]);
    }

    public function store(BannerRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = null;

            if ($request->hasFile('cover')) {
                $path = $this->fileUploadService->upload(
                    $request->file('cover'),
                    self::BANNER_DIRECTORY
                );
            }

            $data['cover'] = $path;
            $banner = Banner::create($data);

            return response()->json([
                'error' => false,
                'message' => 'Banner created successfully',
                'data' => $banner
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Error creating banner: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Failed to create banner'
            ], 500);
        }
    }

    public function show(Banner $banner): JsonResponse
    {
        return response()->json([
            'error' => false,
            'message' => 'Banner retrieved successfully',
            'data' => $banner
        ]);
    }

    public function update(BannerRequest $request, Banner $banner): JsonResponse
    {
        try {
            $data = $request->validated();
            $path = $banner->cover;

            if ($request->hasFile('cover')) {
                $path = $this->fileUploadService->upload(
                    $request->file('cover'),
                    self::BANNER_DIRECTORY,
                    $path
                );
            }

            $data['cover'] = $path;
            $banner->update($data);
            $banner->refresh();

            return response()->json([
                'error' => false,
                'message' => 'Banner updated successfully',
                'data' => $banner
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Error updating banner: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Failed to update banner'
            ], 500);
        }
    }

    public function destroy(Banner $banner): JsonResponse
    {
        if ($banner->cover) {
            $this->fileUploadService->delete($banner->cover);
        }

        $banner->delete();

        return response()->json([
            'error' => false,
            'message' => 'Banner deleted successfully'
        ], 200);
    }
}
