<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Lesson */
class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $progress = $this->progressFor($user);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'sort_order' => $this->sort_order,
            'duration_minutes' => $this->duration_minutes,
            'is_free_preview' => $this->is_free_preview,
            'is_locked' => ! $this->isUnlockedFor($user),
            'video_url' => $this->when(
                $this->isUnlockedFor($user),
                $this->video_url
            ),
            'progress' => $progress ? [
                'watched_seconds' => $progress->watched_seconds,
                'completed' => $progress->completed,
                'completed_at' => $progress->completed_at,
            ] : null,
        ];
    }
}
