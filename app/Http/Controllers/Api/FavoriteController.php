<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseCardResource;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        $courses = Course::query()
            ->published()
            ->whereHas('favoredByUsers', fn ($q) => $q->where('users.id', $request->user()->id))
            ->with('category', 'instructor')
            ->get();

        $lessons = Lesson::query()
            ->whereHas('favoredByUsers', fn ($q) => $q->where('users.id', $request->user()->id))
            ->with('course.category', 'course.instructor')
            ->get();

        return response()->json([
            'courses' => CourseCardResource::collection($courses),
            'lessons' => LessonResource::collection($lessons),
        ]);
    }

    public function store(Request $request, Course $course): \Illuminate\Http\JsonResponse
    {
        abort_unless($course->published_at && $course->published_at->isPast(), 404);

        $request->user()->favoriteCourses()->syncWithoutDetaching([$course->id]);

        return response()->json(['message' => 'Favorited']);
    }

    public function destroy(Request $request, Course $course): \Illuminate\Http\JsonResponse
    {
        $request->user()->favoriteCourses()->detach($course->id);

        return response()->json(['message' => 'Removed']);
    }

    public function storeLesson(Request $request, Lesson $lesson): \Illuminate\Http\JsonResponse
    {
        $course = $lesson->course;
        abort_unless($course->published_at && $course->published_at->isPast(), 404);

        $request->user()->favoriteLessons()->syncWithoutDetaching([$lesson->id]);

        return response()->json(['message' => 'Favorited']);
    }

    public function destroyLesson(Request $request, Lesson $lesson): \Illuminate\Http\JsonResponse
    {
        $request->user()->favoriteLessons()->detach($lesson->id);

        return response()->json(['message' => 'Removed']);
    }
}
