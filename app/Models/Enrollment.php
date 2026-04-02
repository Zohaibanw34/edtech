<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'completed_lessons_count',
        'time_spent_minutes',
        'last_accessed_at',
    ];

    protected function casts(): array
    {
        return [
            'last_accessed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function refreshProgressFromLessons(): void
    {
        $completed = LessonProgress::query()
            ->where('user_id', $this->user_id)
            ->where('completed', true)
            ->whereIn('lesson_id', $this->course->lessons()->pluck('id'))
            ->count();

        $minutes = LessonProgress::query()
            ->where('user_id', $this->user_id)
            ->whereIn('lesson_id', $this->course->lessons()->pluck('id'))
            ->sum('watched_seconds');

        $this->update([
            'completed_lessons_count' => $completed,
            'time_spent_minutes' => (int) round($minutes / 60),
        ]);
    }
}
