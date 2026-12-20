<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\LoginResource;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authservice) {}

    public function register(RegisterRequest $request)
    {
        $data = $this->authservice->register($request->validated());
        return response()->json([
            'message' => 'User created successfully',
            'data' => new LoginResource($data),
        ]);
    }

    public function login(LoginRequest $request)
    {
        $data = $this->authservice->login($request->validated());
        return response()->json([
            'message' => 'User logged in successfully',
            'data' => new LoginResource($data),
        ]);
    }

    public function logout()
    {
        $user = Auth::user();
        $user->tokens()->delete();
        $user->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
