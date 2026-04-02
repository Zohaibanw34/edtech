<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'sort_order',
        'duration_minutes',
        'video_url',
        'is_free_preview',
    ];

    protected function casts(): array
    {
        return [
            'is_free_preview' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function favoredByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lesson_user_favorites')
            ->withTimestamps();
    }

    public function isUnlockedFor(?User $user): bool
    {
        if ($this->is_free_preview) {
            return true;
        }

        if (! $user) {
            return false;
        }

        $enrollment = $this->course->userEnrollment($user);

        return $enrollment !== null;
    }

    public function progressFor(?User $user): ?LessonProgress
    {
        if (! $user) {
            return null;
        }

        return $this->progressRecords()->where('user_id', $user->id)->first();
    }
}
