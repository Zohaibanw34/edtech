<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentSummaryResource;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class MyCourseController extends Controller
{
    public function __invoke(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $rows = Enrollment::query()
            ->where('user_id', $request->user()->id)
            ->with(['course.category', 'course.instructor'])
            ->orderByDesc('last_accessed_at')
            ->paginate(20);

        return EnrollmentSummaryResource::collection($rows);
    }
}
