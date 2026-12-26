<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\LaundryCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $token = $user->createToken($credentials['device_name'] ?? 'api-client')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'nim' => $user->nim,
                    'dormitory' => $user->dormitory,
                    'is_admin' => $user->isAdmin(),
                ],
            ],
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'nim' => $user->nim,
                'dormitory' => $user->dormitory,
                'room_number' => $user->room_number,
                'is_admin' => $user->isAdmin(),
                'stats' => $user->getStats(),
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    public function catalog()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'max_weight_kg' => LaundryCatalog::MAX_WEIGHT_KG,
                'operating_hours' => LaundryCatalog::OPERATING_HOURS,
                'dormitories' => LaundryCatalog::DORMITORIES,
                'statuses' => LaundryCatalog::STATUSES,
                'issue_types' => LaundryCatalog::ISSUE_TYPES,
                'clothing_categories' => LaundryCatalog::CLOTHING_CATEGORIES,
            ],
        ]);
    }
}
