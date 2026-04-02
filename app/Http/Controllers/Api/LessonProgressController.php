<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LessonProgressController extends Controller
{
    public function storeForCourse(Request $request, Course $course, Lesson $lesson): \Illuminate\Http\JsonResponse
    {
        abort_unless((int) $lesson->course_id === (int) $course->id, 404);

        return $this->update($request, $lesson);
    }

    public function update(Request $request, Lesson $lesson): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'watched_seconds' => ['sometimes', 'integer', 'min:0'],
            'position_seconds' => ['sometimes', 'integer', 'min:0'],
            'delta_seconds' => ['sometimes', 'integer', 'min:0'],
            'duration_seconds' => ['sometimes', 'integer', 'min:0'],
            'progress_percent' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'completed' => ['sometimes', 'boolean'],
        ]);

        if (! $lesson->isUnlockedFor($request->user())) {
            throw ValidationException::withMessages([
                'lesson' => [__('This lesson is locked.')],
            ]);
        }

        $progress = LessonProgress::firstOrNew([
            'user_id' => $request->user()->id,
            'lesson_id' => $lesson->id,
        ]);

        $watched = (int) ($progress->watched_seconds ?? 0);
        if (isset($data['watched_seconds'])) {
            $watched = max($watched, (int) $data['watched_seconds']);
        }
        if (isset($data['position_seconds'])) {
            $watched = max($watched, (int) $data['position_seconds']);
        }
        if (isset($data['delta_seconds'])) {
            $watched += (int) $data['delta_seconds'];
        }
        if (isset($data['duration_seconds'], $data['progress_percent'])) {
            $derived = (int) round(((float) $data['progress_percent'] / 100) * (int) $data['duration_seconds']);
            $watched = max($watched, $derived);
        }
        $progress->watched_seconds = max(0, $watched);

        if (array_key_exists('completed', $data) && $data['completed'] === true) {
            $progress->completed = true;
            $progress->completed_at = now();
        }

        $progress->save();

        $enrollment = Enrollment::query()
            ->where('user_id', $request->user()->id)
            ->where('course_id', $lesson->course_id)
            ->first();

        if ($enrollment) {
            $enrollment->update(['last_accessed_at' => now()]);
            $enrollment->refreshProgressFromLessons();
        }

        return response()->json([
            'data' => [
                'lesson_id' => $lesson->id,
                'progress' => $progress->fresh(),
            ],
            'lesson_id' => $lesson->id,
            'progress' => $progress->fresh(),
        ]);
    }
}
