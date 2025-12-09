<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function register(Request $req)
    {
        $registerRequest = new RegisterRequest();
        $registerRequest->validate($req);

        $user = User::create([
            'id'       => (string) Str::uuid(),
            'name'     => $req->name,
            'email'    => $req->email,
            'password' => Hash::make($req->password),
            'status'   => 'active',
        ]);

        $accessToken  = JWTAuth::fromUser($user);
        $refreshToken = JWTAuth::fromUser($user, ['exp' => Carbon::now()->addDays(7)->timestamp]);

        return response()->json([
            'user'          => new UserResource($user),
            'access_token'  => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type'    => 'bearer',
            'expires_in'    => config('jwt.ttl') * 60,
        ], 201);
    }

    public function login(Request $req)
    {
        $loginRequest = new LoginRequest();
        $loginRequest->validate($req);

        $credentials = $req->only('email', 'password');

        if (! $accessToken = JWTAuth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user         = auth()->user();

        // Update last login timestamp
        $user->update(['last_login_at' => Carbon::now()]);

        $refreshToken = JWTAuth::fromUser($user, ['exp' => Carbon::now()->addDays(7)->timestamp]);

        return response()->json([
            'status'        => 'success',
            'message'       => 'Login successful',
            'data'          => [
                'user'          => new UserResource($user),
                'access_token'  => $accessToken,
                'refresh_token' => $refreshToken,
                'token_type'    => 'bearer',
                'expires_in'    => config('jwt.ttl') * 60,
            ]
        ]);
    }

    public function me()
    {
        return new UserResource(JWTAuth::parseToken()->authenticate());
    }

    public function refresh(Request $req)
    {
        try {
            // Accept token from Authorization header or request body
            $token = null;
            
            // Check Authorization header first
            $authHeader = $req->header('Authorization');
            if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
                $token = $matches[1];
            } elseif ($req->has('refresh_token')) {
                // Fall back to request body
                $token = $req->input('refresh_token');
            }
            
            if (!$token) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Refresh token not provided',
                ], 400);
            }
            
            // Set the token and refresh it
            JWTAuth::setToken($token);
            $newAccess = JWTAuth::refresh();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Token refreshed successfully',
                'data'          => [
                    'access_token'  => $newAccess,
                    'token_type'    => 'bearer',
                    'expires_in'    => config('jwt.ttl') * 60,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unable to refresh token: ' . $e->getMessage(),
            ], 401);
        }
    }

    public function logout()
    {
        JWTAuth::parseToken()->invalidate();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
