<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Course */
class CourseCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $enrollment = $this->userEnrollment($user);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'teacher' => [
                'name' => $this->instructor?->name,
            ],
            'price' => [
                'cents' => $this->price_cents,
                'currency' => $this->currency,
                'formatted' => number_format($this->price_cents / 100, 2),
            ],
            'thumbnail_url' => $this->thumbnail_url,
            'duration_minutes' => $this->duration_minutes,
            'duration_hours' => round(((int) $this->duration_minutes) / 60, 2),
            'lessons_count' => $this->lesson_count,
            'lesson_count' => $this->lesson_count,
            'popularity_score' => $this->popularity_score,
            'published_at' => $this->published_at,
            'is_popular' => (int) $this->popularity_score >= 80,
            'is_new' => $this->published_at ? $this->published_at->gt(now()->subDays(30)) : false,
            'is_favourite' => $this->isFavoritedBy($user),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'instructor' => $this->whenLoaded('instructor', fn () => [
                'id' => $this->instructor?->id,
                'name' => $this->instructor?->name,
                'avatar_url' => $this->instructor?->avatar_url,
            ]),
            'is_favorited' => $this->isFavoritedBy($user),
            'enrollment' => $enrollment ? [
                'completed_lessons_count' => $enrollment->completed_lessons_count,
                'time_spent_minutes' => $enrollment->time_spent_minutes,
                'last_accessed_at' => $enrollment->last_accessed_at,
            ] : null,
        ];
    }
}
