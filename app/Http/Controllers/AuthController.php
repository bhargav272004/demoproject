<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Laravel\Passport\TokenRepository;
// use Laravel\Passport\RefreshTokenRepository;
// use Laravel\Passport\Repositories\TokenRepository;
use Laravel\Passport\Repositories\RefreshTokenRepository; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cookie;
use App\Models\User;

class AuthController extends Controller
{
  
  
    public function login(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validate->errors()
            ], 422);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid login credentials'
            ], 401); 
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return response()->json([
                'status' => false,
                'message' => 'User is inactive.'
            ], 403);
        }

        // Create Passport Token
        $token = $user->createToken('UserToken')->accessToken;

        // Create Cookie session
        Cookie::queue('auth_token', $token, 60 * 24); 

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user
        ]);
    }

    /**
     * LOGOUT (Passport + Cookies)
     */
   
    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'User not logged in'], 401);
        }

        // Delete current access token
        $token = $user->currentAccessToken();
        if ($token) {
            $token->delete(); // automatically revokes token + related refresh tokens
        }

        // Remove auth cookie
        return response()->json([
            'message' => 'Logged out successfully'
        ])->cookie('auth_token', '', -1);
    }

    /**
     * PROFILE DATA
     */
    public function profile(Request $request)
    {
        return response()->json([
            'status' => true,
            'user' => $request->user()
        ]);
    }
}