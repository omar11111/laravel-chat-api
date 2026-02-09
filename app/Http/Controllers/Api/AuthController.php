<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse; 

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = auth()->login($user);

        return $this->successResponse([
            'user' => $user,
            'authorisation' => [
                'token' => $token,
                'type'  => 'bearer',
            ]
        ], 'User created successfully', 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        $token = auth()->attempt($credentials);

        if (!$token) {
            return $this->errorResponse('Unauthorized: Invalid credentials', 401);
        }

        $user = auth()->user();

        return $this->successResponse([
            'user' => $user,
            'authorisation' => [
                'token' => $token,
                'type'  => 'bearer',
            ]
        ], 'User logged in successfully');
    }

    public function logout()
    {
        auth()->logout();
        return $this->successResponse([], 'Successfully logged out');
    }


}
