<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    public function __construct(
        protected OtpService $otp
    ) {}

    public function forgot(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);

        // OTP-based password reset: always respond generically to avoid user enumeration.
        $userExists = User::where('email', $data['email'])->exists();

        if ($userExists) {
            try {
                $this->otp->issueForEmail($data['email']);
            } catch (\Throwable $e) {
                report($e);

                return response()->json([
                    'message' => __('Unable to send verification code. Please try again later.'),
                ], 503);
            }
        }

        return response()->json([
            'data' => [
                'message' => __('If this email is valid, a code was sent.'),
                'expires_in_seconds' => 600,
            ],
        ]);
    }

    public function reset(Request $request): \Illuminate\Http\JsonResponse
    {
        $email = $request->input('email');
        $code = $request->input('code')
            ?? $request->input('otp')
            ?? $request->input('otp_code')
            ?? $request->input('verification_code');

        if ($email !== null) {
            $request->merge(['email' => is_string($email) ? trim($email) : $email]);
        }
        if ($code !== null) {
            $request->merge(['code' => is_string($code) ? trim($code) : (string) $code]);
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'code' => ['required', 'string', 'size:4'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            // Keep generic messaging to avoid user enumeration.
            throw ValidationException::withMessages([
                'email' => [__('Invalid email or code.')],
            ]);
        }

        if (! $this->otp->verifyForEmail($data['email'], $data['code'])) {
            throw ValidationException::withMessages([
                'code' => [__('Invalid or expired code.')],
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($data['password']),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        return response()->json(['data' => ['message' => __('Password reset successfully.')]]);
    }
}
