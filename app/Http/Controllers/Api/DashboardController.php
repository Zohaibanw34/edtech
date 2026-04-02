<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseCardResource;
use App\Http\Resources\EnrollmentSummaryResource;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LearningSession;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $user->update(['last_seen_at' => now()]);

        $lastEnrollment = Enrollment::query()
            ->where('user_id', $user->id)
            ->with('course.category', 'course.instructor')
            ->latest('last_accessed_at')
            ->first();

        $today = LearningSession::query()
            ->where('user_id', $user->id)
            ->where('session_date', now()->toDateString())
            ->value('minutes') ?? 0;

        $planEnrollments = Enrollment::query()
            ->where('user_id', $user->id)
            ->with('course.category', 'course.instructor')
            ->orderByDesc('last_accessed_at')
            ->limit(5)
            ->get();

        $featured = Course::query()
            ->published()
            ->with('category', 'instructor')
            ->where('is_featured', true)
            ->limit(6)
            ->get();

        return response()->json([
            'data' => [
                'learned_today_minutes' => $today,
                'learned_today_seconds' => $today * 60,
                'daily_goal_minutes' => 60,
                'total_hours' => round(
                    ((int) LearningSession::query()->where('user_id', $user->id)->sum('minutes')) / 60,
                    2
                ),
                'total_days' => (int) LearningSession::query()
                    ->where('user_id', $user->id)
                    ->selectRaw('COUNT(DISTINCT session_date) as aggregate')
                    ->value('aggregate'),
                'learning_cards' => EnrollmentSummaryResource::collection($planEnrollments),
                'learning_plan' => EnrollmentSummaryResource::collection($planEnrollments),
                'meetup' => [
                    'title' => 'Meetup: Let\'s exchange our learning experience',
                    'subtitle' => 'Join learners in your topics — more features coming soon.',
                ],
            ],
            'greeting' => [
                'name' => $user->name,
                'tagline' => __('Let\'s start learning'),
            ],
            'last_session' => $lastEnrollment
                ? new EnrollmentSummaryResource($lastEnrollment)
                : null,
            'today_learning_minutes' => $today,
            'learning_plan' => EnrollmentSummaryResource::collection($planEnrollments),
            'promo' => [
                'title' => 'What do you want to learn today?',
                'cta_label' => 'Get Started',
            ],
            'meetup' => [
                'title' => 'Meetup: Let\'s exchange our learning experience',
                'subtitle' => 'Join learners in your topics — more features coming soon.',
            ],
            'featured_courses' => CourseCardResource::collection($featured),
        ]);
    }
}
