<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected array $allowed = ['google', 'facebook'];

    public function redirect(string $provider, Request $request): mixed
    {
        abort_unless(in_array($provider, $this->allowed, true), 404);

        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function callback(string $provider, Request $request): \Illuminate\Http\JsonResponse
    {
        abort_unless(in_array($provider, $this->allowed, true), 404);

        $social = Socialite::driver($provider)->stateless()->user();

        $user = User::query()
            ->where('provider', $provider)
            ->where('provider_id', (string) $social->getId())
            ->first();

        if (! $user) {
            $email = $social->getEmail();
            if ($email) {
                $user = User::where('email', $email)->first();
            }

            if ($user) {
                $user->update([
                    'provider' => $provider,
                    'provider_id' => (string) $social->getId(),
                    'avatar_url' => $social->getAvatar() ?? $user->avatar_url,
                ]);
            } else {
                $user = User::create([
                    'name' => $social->getName() ?: 'Learner',
                    'email' => $email ?: Str::uuid().'@'. $provider.'.oauth',
                    'password' => null,
                    'provider' => $provider,
                    'provider_id' => (string) $social->getId(),
                    'avatar_url' => $social->getAvatar(),
                    'email_verified_at' => $email ? now() : null,
                ]);
            }
        } else {
            $user->update([
                'name' => $social->getName() ?: $user->name,
                'avatar_url' => $social->getAvatar() ?? $user->avatar_url,
                'last_seen_at' => now(),
            ]);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }
}
