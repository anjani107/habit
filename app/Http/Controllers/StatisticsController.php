<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $habits = $request->user()->habits()
            ->where('is_archived', false)
            ->with('category')
            ->get();

        $stats = $habits->map(function ($h) {
            return [
                'habit' => $h,
                'current_streak' => $h->currentStreak(),
                'best_streak' => $h->bestStreak(),
                'rate_30' => round($h->completionRate(30) * 100),
                'rate_365' => round($h->completionRate(365) * 100),
            ];
        })->sortByDesc('current_streak')->values();

        // Aggregate stats
        $totalHabits = $habits->count();
        $totalCompletedToday = $habits->filter(fn ($h) => $h->isCompletedOn(Carbon::today()))->count();
        $totalScheduledToday = $habits->filter(fn ($h) => $h->isScheduledFor(Carbon::today()))->count();

        // 30-day weekday breakdown
        $weekdayCounts = array_fill(1, 7, 0);
        $weekdayTotals = array_fill(1, 7, 0);
        $cursor = Carbon::today()->subDays(29);
        while ($cursor->lte(Carbon::today())) {
            foreach ($habits as $h) {
                if ($h->isScheduledFor($cursor)) {
                    $weekdayTotals[$cursor->dayOfWeekIso]++;
                    if ($h->isCompletedOn($cursor)) $weekdayCounts[$cursor->dayOfWeekIso]++;
                }
            }
            $cursor->addDay();
        }
        $weekdayRates = [];
        foreach ($weekdayTotals as $d => $tot) {
            $weekdayRates[$d] = $tot === 0 ? 0 : round(($weekdayCounts[$d] / $tot) * 100);
        }

        return view('statistics.index', compact(
            'stats', 'totalHabits', 'totalCompletedToday', 'totalScheduledToday', 'weekdayRates'
        ));
    }
}
