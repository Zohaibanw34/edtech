<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private function authPayload(User $user): array
    {
        $accessToken = $user->createToken('mobile')->plainTextToken;
        $refreshToken = $user->createToken('mobile_refresh')->plainTextToken;

        return [
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
            ],
            'session' => [
                'accessToken' => $accessToken,
                'refreshToken' => $refreshToken,
            ],
            // Backward compatibility for existing clients.
            'token' => $accessToken,
        ];
    }

    public function signup(Request $request): \Illuminate\Http\JsonResponse
    {
        return $this->register($request);
    }

    public function register(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms_accepted' => ['accepted'],
        ]);

        $user = User::create([
            'name' => $data['name'] ?? strstr($data['email'], '@', true),
            'email' => $data['email'],
            'password' => $data['password'],
            'email_verified_at' => now(),
        ]);

        $payload = $this->authPayload($user);
        $payload['user_profile'] = (new UserResource($user))->toArray($request);

        return response()->json([
            'data' => $payload,
        ], 201);
    }

    public function login(Request $request): \Illuminate\Http\JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! $user->password || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        $user->update(['last_seen_at' => now()]);
        $payload = $this->authPayload($user);
        $payload['user_profile'] = (new UserResource($user))->toArray($request);

        return response()->json([
            'data' => $payload,
        ]);
    }

    public function logout(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['data' => ['message' => 'Logged out']]);
    }

    public function refreshToken(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $request->user()->currentAccessToken()?->delete();
        $accessToken = $user->createToken('mobile')->plainTextToken;
        $refreshToken = $user->createToken('mobile_refresh')->plainTextToken;

        return response()->json([
            'data' => [
                'session' => [
                    'accessToken' => $accessToken,
                    'refreshToken' => $refreshToken,
                ],
                'token' => $accessToken,
            ],
        ]);
    }

    public function changePassword(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (! $request->user()->password) {
            throw ValidationException::withMessages([
                'current_password' => [__('No password is set for this account.')],
            ]);
        }

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            throw ValidationException::withMessages([
                'current_password' => [__('The current password does not match.')],
            ]);
        }

        if (Hash::check($data['new_password'], $request->user()->password)) {
            throw ValidationException::withMessages([
                'new_password' => [__('New password must differ from your current password.')],
            ]);
        }

        $request->user()->update([
            'password' => $data['new_password'],
        ]);

        return response()->json(['data' => ['message' => 'Password updated']]);
    }
}
