<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\UserAppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'data' => (new UserResource($request->user()))->toArray($request),
        ]);
    }

    public function update(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['sometimes', 'nullable', 'string', 'max:120'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['sometimes', 'nullable', 'string', 'max:32', Rule::unique('users', 'phone')->ignore($user->id)],
            'bio' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'avatar_url' => ['sometimes', 'nullable', 'string', 'max:2048'],
        ]);

        // Normalize empty strings coming from some mobile clients
        foreach (['name', 'email', 'phone', 'bio', 'avatar_url'] as $k) {
            if (array_key_exists($k, $data) && is_string($data[$k]) && trim($data[$k]) === '') {
                $data[$k] = null;
            }
        }

        $user->update($data);

        return response()->json([
            'data' => (new UserResource($user->fresh()))->toArray($request),
        ]);
    }

    public function uploadAvatar(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            // Support common multipart field names used by mobile/web clients.
            'file' => ['sometimes', 'image', 'max:5120'],
            'avatar' => ['sometimes', 'image', 'max:5120'],
            // Support base64 (data URL) uploads for clients that can't do multipart reliably.
            'base64' => ['sometimes', 'string', 'max:10000000'],
        ]);

        $upload = $request->file('file') ?? $request->file('avatar');

        if ($upload) {
            $path = $upload->store('avatars', 'public');
        } else {
            $base64 = (string) $request->input('base64', '');
            $path = $this->storeBase64ImageToPublic($base64);
        }

        // Don't depend on APP_URL being correct for LAN testing.
        $url = rtrim($request->getSchemeAndHttpHost(), '/').'/storage/'.$path;

        $request->user()->update(['avatar_url' => $url]);

        return response()->json([
            'data' => (new UserResource($request->user()->fresh()))->toArray($request),
        ]);
    }

    protected function storeBase64ImageToPublic(string $base64): string
    {
        $base64 = trim($base64);
        if ($base64 === '') {
            abort(422, 'Avatar image is required.');
        }

        // Accept both raw base64 and data URLs.
        $mime = null;
        if (preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/', $base64, $m) === 1) {
            $mime = strtolower($m[1]);
            $base64 = $m[2];
        }

        $binary = base64_decode($base64, true);
        if ($binary === false) {
            abort(422, 'Invalid base64 image data.');
        }

        $ext = match ($mime) {
            'image/png' => 'png',
            'image/jpeg', 'image/jpg' => 'jpg',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'png',
        };

        $path = 'avatars/'.Str::uuid().'.'.$ext;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    public function showSettings(Request $request): \Illuminate\Http\JsonResponse
    {
        $row = UserAppSetting::query()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['data' => []]
        );

        $settings = array_merge([
            'push_notifications' => true,
            'course_reminders' => true,
            'wifi_downloads_only' => false,
            'private_profile' => false,
        ], $row->data ?? []);

        return response()->json([
            'data' => $settings,
            'settings' => $settings,
        ]);
    }

    public function updateSettings(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'settings' => ['sometimes', 'array'],
            'push_notifications' => ['sometimes', 'boolean'],
            'course_reminders' => ['sometimes', 'boolean'],
            'wifi_downloads_only' => ['sometimes', 'boolean'],
            'private_profile' => ['sometimes', 'boolean'],
        ]);

        $row = UserAppSetting::query()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['data' => []]
        );

        $flat = array_filter([
            'push_notifications' => $data['push_notifications'] ?? null,
            'course_reminders' => $data['course_reminders'] ?? null,
            'wifi_downloads_only' => $data['wifi_downloads_only'] ?? null,
            'private_profile' => $data['private_profile'] ?? null,
        ], fn ($v) => $v !== null);

        $incoming = array_merge($data['settings'] ?? [], $flat);
        $merged = array_merge($row->data ?? [], $incoming);
        $row->update(['data' => $merged]);

        return response()->json([
            'data' => $row->data,
            'settings' => $row->data,
        ]);
    }

    public function setTransactionPin(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'pin' => ['required', 'digits_between:4,8', 'confirmed'],
        ]);

        $request->user()->update([
            'transaction_pin' => Hash::make($data['pin']),
        ]);

        return response()->json(['message' => 'PIN saved']);
    }
}
