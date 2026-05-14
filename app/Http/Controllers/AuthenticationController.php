<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{
    function register(RegisterRequest $request)
    {
        try {
            if (User::where('email', $request->email)->exists()) {
                return response()->json(['message' => "Email already exists."], 409);
            }
            User::create($request->all());
            return response()->json(['message' => "User created successfully."], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => "Something went wrong, Please Try Again Later."], 500);
        }
    }

    function login(LoginRequest $request)
    {
        try {
            if (!Auth::attempt($request->all())) {
                return response()->json(['message' => 'Invalid credentials.'], 401);
            }
            $user = auth()->user();
            $token = $user->createToken('login_token');
            return response()->json(['user' => $user, 'token' => $token->plainTextToken]);
        } catch (\Exception $e) {
            return response()->json(['message' => "Something went wrong, Please Try Again Later."], 500);
        }
    }

    function logout()
    {
        try {
            auth()->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Logged out Sucessfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => "Something went wrong, Please Try Again Later."], 500);
        }
    }

    public function get_user_details()
    {
        try {
            return response()->json(['user' => auth()->user()]);
        } catch (\Exception $e) {
            return response()->json(['message' => "Something went wrong, Please Try Again Later."], 500);
        }
    }
}
