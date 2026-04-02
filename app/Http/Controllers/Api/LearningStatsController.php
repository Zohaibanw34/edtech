<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\LearningSession;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LearningStatsController extends Controller
{
    public function __invoke(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $today = LearningSession::query()
            ->where('user_id', $user->id)
            ->where('session_date', now()->toDateString())
            ->value('minutes') ?? 0;

        $totalMinutes = (int) LearningSession::query()
            ->where('user_id', $user->id)
            ->sum('minutes');

        $distinctDays = (int) LearningSession::query()
            ->where('user_id', $user->id)
            ->selectRaw('COUNT(DISTINCT session_date) as aggregate')
            ->value('aggregate');

        $weekStart = Carbon::now()->startOfWeek();
        $weekDots = collect(range(0, 6))->map(function (int $i) use ($user, $weekStart): array {
            $day = $weekStart->copy()->addDays($i)->toDateString();
            $minutes = LearningSession::query()
                ->where('user_id', $user->id)
                ->where('session_date', $day)
                ->value('minutes') ?? 0;

            return [
                'date' => $day,
                'active' => $minutes > 0,
                'minutes' => $minutes,
            ];
        });

        return response()->json([
            'data' => [
                'learned_today_minutes' => $today,
                'learned_today_seconds' => $today * 60,
                'daily_goal_minutes' => 60,
                'total_hours' => round($totalMinutes / 60, 2),
                'total_days' => $distinctDays,
                'week' => $weekDots,
            ],
            'learned_today_minutes' => $today,
            'total_hours' => round($totalMinutes / 60, 2),
            'total_days' => $distinctDays,
            'week' => $weekDots,
        ]);
    }

    public function recordMinutes(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'minutes' => ['required', 'integer', 'min:1', 'max:720'],
            'date' => ['sometimes', 'date'],
        ]);

        $date = isset($data['date'])
            ? Carbon::parse($data['date'])->toDateString()
            : now()->toDateString();

        $session = LearningSession::query()->firstOrNew([
            'user_id' => $request->user()->id,
            'session_date' => $date,
        ]);

        $session->minutes = (int) $session->minutes + $data['minutes'];
        $session->save();

        $enrollment = Enrollment::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('last_accessed_at')
            ->first();

        if ($enrollment) {
            $enrollment->increment('time_spent_minutes', $data['minutes']);
        }

        $request->user()->update(['last_seen_at' => now()]);

        return response()->json([
            'data' => [
                'session_date' => $session->session_date,
                'minutes_total' => $session->minutes,
            ],
        ]);
    }
}
