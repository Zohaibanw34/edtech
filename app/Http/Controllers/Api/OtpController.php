<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OtpController extends Controller
{
    public function __construct(
        protected OtpService $otp
    ) {}

    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required_without:email', 'nullable', 'string', 'max:32'],
            'email' => ['required_without:phone', 'nullable', 'email', 'max:255'],
        ]);

        try {
            $hasPhone = ! empty($data['phone']);
            $hasEmail = ! empty($data['email']);

            if ($hasPhone && $hasEmail) {
                $this->otp->issueForPhoneAndEmail($data['phone'], $data['email']);
            } elseif ($hasEmail) {
                $this->otp->issueForEmail($data['email']);
            } else {
                $this->otp->issueForPhone($data['phone']);
            }
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => __('Unable to send verification code. Please try again later.'),
            ], 503);
        }

        return response()->json([
            'data' => [
                'message' => 'If the provided contact is valid, a code was sent.',
                'expires_in_seconds' => 600,
            ],
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $phone = $request->input('phone')
            ?? $request->input('mobile')
            ?? $request->input('phone_number');
        $email = $request->input('email');
        $code = $request->input('code')
            ?? $request->input('otp')
            ?? $request->input('otp_code')
            ?? $request->input('verification_code');

        if ($phone !== null) {
            $request->merge(['phone' => is_string($phone) ? trim($phone) : $phone]);
        }
        if ($email !== null) {
            $request->merge(['email' => is_string($email) ? trim($email) : $email]);
        }
        if ($code !== null) {
            $request->merge(['code' => is_string($code) ? trim($code) : (string) $code]);
        }

        $data = $request->validate([
            'phone' => ['required_without:email', 'nullable', 'string', 'max:32'],
            'email' => ['required_without:phone', 'nullable', 'email', 'max:255'],
            'code' => ['required', 'string', 'size:4'],
            'name' => ['sometimes', 'string', 'max:120'],
        ]);

        $usingEmail = ! empty($data['email']);

        if ($usingEmail) {
            if (! $this->otp->verifyForEmail($data['email'], $data['code'])) {
                throw ValidationException::withMessages([
                    'code' => [__('Invalid or expired code.')],
                ]);
            }

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'] ?? strstr($data['email'], '@', true),
                    'password' => null,
                    'email_verified_at' => now(),
                ]
            );

            if (! $user->wasRecentlyCreated) {
                $user->update([
                    'email_verified_at' => now(),
                    'name' => $data['name'] ?? $user->name,
                ]);
            }
        } else {
            if (! $this->otp->verifyForPhone($data['phone'], $data['code'])) {
                throw ValidationException::withMessages([
                    'code' => [__('Invalid or expired code.')],
                ]);
            }

            $user = User::firstOrCreate(
                ['phone' => $data['phone']],
                [
                    'name' => $data['name'] ?? 'Learner',
                    'password' => null,
                    'phone_verified_at' => now(),
                ]
            );

            if (! $user->wasRecentlyCreated) {
                $user->update([
                    'phone_verified_at' => now(),
                    'name' => $data['name'] ?? $user->name,
                ]);
            }
        }

        $user->update(['last_seen_at' => now()]);
        $accessToken = $user->createToken('mobile')->plainTextToken;
        $refreshToken = $user->createToken('mobile_refresh')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'profile' => new UserResource($user),
                ],
                'session' => [
                    'accessToken' => $accessToken,
                    'refreshToken' => $refreshToken,
                ],
                'token' => $accessToken,
            ],
        ], 201);
    }
}
