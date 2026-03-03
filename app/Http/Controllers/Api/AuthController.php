<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, AuthService $authService)
{
    $result = $authService->register([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => $request->password,
        'role'     => 'user', // ✅ ONLY ONE ROLE
    ]);

    return response()->json([
        'message' => 'Registration successful',
        'token'   => $result['token'],
        'user'    => $result['user'],
    ], 201);
}

    public function login(LoginRequest $request, AuthService $authService)
    {
    $result = $authService->attemptLogin($request->only('email', 'password'));

    if (!$result) {
        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }
     return response()->json([
        'message' => 'Login successful',
        'token'   => $result['token'],
        'user'    => $result['user'],
    ]);
}
     public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}