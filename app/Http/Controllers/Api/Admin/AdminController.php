<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\AdminRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\AdminResource;

class AdminController extends Controller
{
    public function update(AdminRequest $request, Admin $admin): JsonResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('profile')) {
                $data['profile'] = $request->file('profile')->store('admin_profiles', 'public');
            }

            if (array_key_exists('password', $data) && $data['password']) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $admin->update($data);

            return response()->json([
                'error' => false,
                'message' => 'Admin updated successfully',
                'data' => new AdminResource($admin),
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return response()->json([
                'error' => true,
                'message' => 'Unable to update admin',
                'data' => [],
            ], 500);
        }
    }

    public function toggleActive(Admin $admin): JsonResponse
    {
        try {
            $admin->is_active = ! $admin->is_active;
            $admin->save();

            return response()->json([
                'error' => false,
                'message' => 'Admin active status toggled',
                'data' => new AdminResource($admin),
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return response()->json([
                'error' => true,
                'message' => 'Unable to toggle admin status',
                'data' => [],
            ], 500);
        }
    }

    public function destroy(Admin $admin): JsonResponse
    {
        try {
            
            $admin->delete();

            return response()->json([
                'error' => false,
                'message' => 'Admin deleted successfully',
                'data' => [],
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return response()->json([
                'error' => true,
                'message' => 'Unable to delete admin',
                'data' => [],
            ], 500);
        }
    }
}