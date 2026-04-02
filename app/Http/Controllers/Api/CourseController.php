<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseCardResource;
use App\Http\Resources\CourseDetailResource;
use App\Http\Resources\EnrollmentSummaryResource;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        if ($request->filled('q')) {
            return $this->search($request);
        }

        $data = $request->validate([
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'sort' => ['sometimes', 'in:all,popular,new'],
            'price_min_cents' => ['sometimes', 'integer', 'min:0'],
            'price_max_cents' => ['sometimes', 'integer', 'min:0'],
            'duration_min_minutes' => ['sometimes', 'integer', 'min:0'],
            'duration_max_minutes' => ['sometimes', 'integer', 'min:0'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $q = Course::query()
            ->published()
            ->with('category', 'instructor');

        if (! empty($data['category_id'])) {
            $q->where('category_id', $data['category_id']);
        }

        if (! empty($data['category_ids'])) {
            $q->whereIn('category_id', $data['category_ids']);
        }

        if (! empty($data['price_min_cents'])) {
            $q->where('price_cents', '>=', $data['price_min_cents']);
        }

        if (! empty($data['price_max_cents'])) {
            $q->where('price_cents', '<=', $data['price_max_cents']);
        }

        if (! empty($data['duration_min_minutes'])) {
            $q->where('duration_minutes', '>=', $data['duration_min_minutes']);
        }

        if (! empty($data['duration_max_minutes'])) {
            $q->where('duration_minutes', '<=', $data['duration_max_minutes']);
        }

        $sort = $data['sort'] ?? 'all';
        if ($sort === 'popular') {
            $q->popular();
        } elseif ($sort === 'new') {
            $q->newest();
        } else {
            $q->orderBy('title');
        }

        $perPage = $data['per_page'] ?? 15;

        return CourseCardResource::collection(
            $q->paginate($perPage)->withQueryString()
        );
    }

    public function show(Request $request, Course $course): CourseDetailResource
    {
        abort_unless($course->published_at && $course->published_at->isPast(), 404);

        $course->load(['category', 'instructor', 'lessons']);

        return new CourseDetailResource($course);
    }

    public function search(Request $request): AnonymousResourceCollection
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:120'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $data['q']).'%';

        $q = Course::query()
            ->published()
            ->with('category', 'instructor')
            ->where(function ($sub) use ($term): void {
                $sub->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->orderByDesc('popularity_score');

        $perPage = $data['per_page'] ?? 15;

        return CourseCardResource::collection(
            $q->paginate($perPage)->withQueryString()
        );
    }

    public function lessons(Request $request, Course $course): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        abort_unless($course->published_at && $course->published_at->isPast(), 404);
        $course->load('lessons');

        return LessonResource::collection($course->lessons);
    }

    public function progress(Request $request, Course $course): \Illuminate\Http\JsonResponse
    {
        abort_unless($course->published_at && $course->published_at->isPast(), 404);

        $user = $request->user();
        $enrollment = $course->userEnrollment($user);

        $lessonProgress = $course->lessons()->orderBy('sort_order')->get()->map(function (Lesson $lesson) use ($user): array {
            $p = $lesson->progressFor($user);

            return [
                'lesson_id' => $lesson->id,
                'watched_seconds' => $p?->watched_seconds ?? 0,
                'completed' => $p?->completed ?? false,
            ];
        });

        return response()->json([
            'course_id' => $course->id,
            'enrollment' => $enrollment ? new EnrollmentSummaryResource($enrollment) : null,
            'lesson_progress' => $lessonProgress,
        ]);
    }

    public function purchase(Request $request, Course $course): \Illuminate\Http\JsonResponse
    {
        abort_unless($course->published_at && $course->published_at->isPast(), 404);
        $request->merge(['course_id' => $course->id]);

        return app(PaymentController::class)->checkout($request);
    }
}
