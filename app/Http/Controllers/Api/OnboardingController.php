<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class OnboardingController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'slides' => [
                [
                    'key' => 'trials',
                    'title' => 'Numerous free trial courses',
                    'body' => 'Explore subjects before you commit — pick up skills at your pace.',
                    'illustration' => asset('images/onboarding/trials.svg'),
                ],
                [
                    'key' => 'easy',
                    'title' => 'Quick and easy learning',
                    'body' => 'Short lessons, clear progress, and reminders built for busy days.',
                    'illustration' => asset('images/onboarding/easy.svg'),
                ],
                [
                    'key' => 'plan',
                    'title' => 'Create your own study plan',
                    'body' => 'Build a path that fits your goals and track every milestone.',
                    'illustration' => asset('images/onboarding/plan.svg'),
                ],
            ],
        ]);
    }
}
