<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Enrollment */
class EnrollmentSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $course = $this->course;
        $totalLessons = $course?->lesson_count ?? 0;

        return [
            'course' => new CourseCardResource($this->whenLoaded('course')),
            'completed_lessons' => $this->completed_lessons_count,
            'completed_lessons_count' => $this->completed_lessons_count,
            'lessons_count' => $totalLessons,
            'total_lessons' => $totalLessons,
            'progress_percent' => $totalLessons > 0
                ? round(min(100, ($this->completed_lessons_count / $totalLessons) * 100))
                : 0,
            'time_spent_minutes' => $this->time_spent_minutes,
            'purchased_at' => $this->created_at,
            'purchase_id' => $this->payment_id ?? null,
            'last_accessed_at' => $this->last_accessed_at,
        ];
    }
}
