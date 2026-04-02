<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Course */
class CourseDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $base = (new CourseCardResource($this))->toArray($request);

        return array_merge($base, [
            'lessons' => LessonResource::collection($this->whenLoaded('lessons')),
        ]);
    }
}
