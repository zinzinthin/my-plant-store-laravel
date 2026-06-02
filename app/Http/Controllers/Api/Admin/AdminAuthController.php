<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Admin;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\AdminRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AdminAuthController extends Controller
{
    public function register(AdminRequest $request, FileUploadService $fileUploadService): JsonResponse
    {
        try {
            $data = $request->validated();

            $profileValue = null;
            if ($request->hasFile('profile')) {
                $file = $request->file('profile');
                $profileValue = $fileUploadService->upload($file, 'admin_profiles');
            }

            $data['profile'] = $profileValue;
            $data['password'] = Hash::make($data['password']);

            $admin = Admin::create($data);

            $token = $admin->createToken('api-token')->plainTextToken;

            return response()->json([
                'error' => false,
                'message' => 'Admin registered successfully',
                'data' => [
                    'admin' => new AdminResource($admin),
                    'token' => $token,
                ],
            ], 201);
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return response()->json([
                'error' => true,
                'message' => 'Unable to register admin',
                'data' => [],
            ], 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $v = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            if ($v->fails()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Validation failed',
                    'data' => ['errors' => $v->errors()],
                ], 422);
            }

            $admin = Admin::where('email', $request->email)->first();

            if (!$admin || !Hash::check($request->password, $admin->password)) {
                return response()->json([
                    'error' => true,
                    'message' => 'Invalid credentials',
                    'data' => [],
                ], 401);
            }

            $token = $admin->createToken('api-token')->plainTextToken;

            return response()->json([
                'error' => false,
                'message' => 'Login successful',
                'data' => [
                    'admin' => new AdminResource($admin),
                    'token' => $token,
                ],
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return response()->json([
                'error' => true,
                'message' => 'Unable to login',
                'data' => [],
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            if ($user && $user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
            }

            return response()->json([
                'error' => false,
                'message' => 'Logged out',
                'data' => [],
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return response()->json([
                'error' => true,
                'message' => 'Unable to logout',
                'data' => [],
            ], 500);
        }
    }

    public function me(Request $request): JsonResponse
    {
        try {
            return response()->json([
                'error' => false,
                'message' => 'Current admin retrieved',
                'data' => new AdminResource($request->user()),
            ]);
        } catch (\Throwable $th) {
            Log::error($th->getMessage(), ['trace' => $th->getTraceAsString()]);

            return response()->json([
                'error' => true,
                'message' => 'Unable to fetch admin details',
                'data' => [],
            ], 500);
        }
    }
}