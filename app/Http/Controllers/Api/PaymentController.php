<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseCardResource;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Notifications\GenericDatabaseNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function methods(Request $request): JsonResponse
    {
        $items = [
            [
                'id' => 'test_card_1',
                'type' => 'card',
                'label' => 'My card',
                'name' => 'My card',
                'brand' => 'visa',
                'last4' => '4242',
                'masked_number' => '**** **** **** 4242',
                'maskedNumber' => '**** **** **** 4242',
                'is_default' => true,
            ],
            [
                'id' => 'test_card_2',
                'type' => 'card',
                'label' => 'Work card',
                'name' => 'Work card',
                'brand' => 'mastercard',
                'last4' => '1111',
                'masked_number' => '**** **** **** 1111',
                'maskedNumber' => '**** **** **** 1111',
                'is_default' => false,
            ],
            [
                'id' => 'jazzcash',
                'type' => 'wallet',
                'label' => 'JazzCash',
                'name' => 'JazzCash',
                'brand' => 'wallet',
                'last4' => null,
                'masked_number' => null,
                'maskedNumber' => null,
                'is_default' => false,
            ],
            [
                'id' => 'easypaisa',
                'type' => 'wallet',
                'label' => 'Easypaisa',
                'name' => 'Easypaisa',
                'brand' => 'wallet',
                'last4' => null,
                'masked_number' => null,
                'maskedNumber' => null,
                'is_default' => false,
            ],
        ];

        return response()->json([
            // Keep both keys so old and new frontend parsers work.
            'data' => $items,
            'methods' => $items,
        ]);
    }

    public function checkout(Request $request): JsonResponse
    {
        // Mobile clients often send camelCase `courseId` instead of snake_case `course_id`.
        if ($request->filled('courseId') && ! $request->filled('course_id')) {
            $request->merge(['course_id' => $request->input('courseId')]);
        }

        $validator = Validator::make($request->all(), [
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(function ($q): void {
                    $q->whereNotNull('published_at')
                        ->where('published_at', '<=', now());
                }),
            ],
            'payment_method_id' => ['sometimes', 'nullable', 'string', 'max:64'],
            'card_holder_name' => ['sometimes', 'nullable', 'string', 'max:120'],
            'name_on_card' => ['sometimes', 'nullable', 'string', 'max:120'],
            'card_number' => ['sometimes', 'nullable', 'string', 'max:32'],
            'expiry' => ['sometimes', 'nullable', 'string', 'max:7'],
            'expiry_date' => ['sometimes', 'nullable', 'string', 'max:7'],
            'cvv' => ['sometimes', 'nullable', 'string', 'max:8'],
        ], [
            'course_id.required' => 'The course id field is required.',
            'course_id.exists' => 'The selected course id is invalid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Checkout Failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $course = Course::query()->findOrFail($data['course_id']);

        $existing = Payment::query()
            ->where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->where('status', 'paid')
            ->exists();

        if ($existing || $course->userEnrollment($request->user())) {
            return response()->json([
                'message' => 'Checkout Failed',
                'errors' => [
                    'course_id' => [__('Already purchased.')],
                ],
            ], 422);
        }

        $holder = $data['card_holder_name'] ?? $data['name_on_card'] ?? null;
        $expiry = $data['expiry'] ?? $data['expiry_date'] ?? null;
        $digits = isset($data['card_number']) ? preg_replace('/\D/', '', (string) $data['card_number']) : '';
        $meta = [
            'payment_method_id' => $data['payment_method_id'] ?? null,
            'card' => [
                'holder' => $holder,
                'last4' => strlen($digits) >= 4 ? substr($digits, -4) : null,
                'expiry' => $expiry,
            ],
        ];
        // Never persist full PAN or CVV — mock gateway only stores non-sensitive metadata.

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'amount_cents' => $course->price_cents,
            'currency' => $course->currency,
            'status' => 'pending',
            'gateway' => 'mock',
            'meta' => $meta,
        ]);

        return response()->json([
            'data' => [
                'payment' => [
                    'id' => $payment->id,
                    'amount_cents' => $payment->amount_cents,
                    'currency' => $payment->currency,
                ],
                'requires_pin' => $request->user()->hasTransactionPin(),
                'client_message' => 'Mock gateway: POST /payments/verify-pin with payment_id and pin when a payment password is set.',
            ],
            'payment_id' => $payment->id,
            'amount_cents' => $payment->amount_cents,
            'currency' => $payment->currency,
            'requires_pin' => $request->user()->hasTransactionPin(),
            'client_message' => 'Mock gateway: POST /payments/verify-pin with payment_id and pin when a payment password is set.',
        ], 201);
    }

    public function show(Request $request, Payment $payment): JsonResponse
    {
        if ($payment->user_id !== $request->user()->id) {
            abort(403);
        }

        $payment->load('course.category', 'course.instructor');

        return response()->json([
            'id' => $payment->id,
            'status' => $payment->status,
            'amount_cents' => $payment->amount_cents,
            'currency' => $payment->currency,
            'course_id' => $payment->course_id,
            'course' => $payment->course ? new CourseCardResource($payment->course) : null,
        ]);
    }

    public function verifyPin(Request $request): JsonResponse
    {
        $rules = [
            'payment_id' => ['required', 'exists:payments,id'],
        ];

        if ($request->user()->hasTransactionPin()) {
            $rules['pin'] = ['required', 'digits_between:4,8'];
        }

        $data = $request->validate($rules);

        $payment = Payment::query()->findOrFail($data['payment_id']);

        if ($payment->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($request->user()->hasTransactionPin()) {
            $request->merge(['transaction_pin' => $data['pin']]);
        }

        return $this->confirm($request, $payment);
    }

    public function confirm(Request $request, Payment $payment): JsonResponse
    {
        if ($payment->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($payment->status === 'paid') {
            throw ValidationException::withMessages([
                'payment' => [__('Already confirmed.')],
            ]);
        }

        $user = $request->user();
        if ($user->hasTransactionPin()) {
            $data = $request->validate([
                'transaction_pin' => ['required', 'digits_between:4,8'],
            ]);
            if (! Hash::check($data['transaction_pin'], $user->transaction_pin)) {
                throw ValidationException::withMessages([
                    'transaction_pin' => [__('Invalid PIN.')],
                ]);
            }
        }

        $payment->update([
            'status' => 'paid',
            'gateway_reference' => 'mock_'.uniqid('', true),
        ]);

        Enrollment::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $payment->course_id,
            ],
            [
                'last_accessed_at' => now(),
            ]
        );

        $user->notify(new GenericDatabaseNotification(
            title: 'Successful purchase!',
            body: 'You now have full access to your new course.',
            category: 'purchase',
            meta: ['course_id' => $payment->course_id],
        ));

        $fresh = $payment->fresh();

        return response()->json([
            'data' => [
                'payment' => [
                    'id' => $fresh->id,
                    'status' => $fresh->status,
                    'paid_at' => $fresh->updated_at,
                ],
                'success' => true,
                'paid' => true,
                'completed' => true,
            ],
            'message' => 'Successful purchase!',
            'payment' => $fresh,
        ]);
    }
}
