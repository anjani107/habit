<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month')
            ? Carbon::parse($request->query('month'))
            : Carbon::today();

        $start = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $end = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $user = $request->user();

        $habits = $user->habits()->where('is_archived', false)->get();

        $days = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $scheduled = $habits->filter(fn ($h) => $h->isScheduledFor($cursor));
            $completed = $scheduled->filter(fn ($h) => $h->isCompletedOn($cursor));

            $days[] = [
                'date' => $cursor->copy(),
                'in_month' => $cursor->month === $month->month,
                'is_today' => $cursor->isToday(),
                'scheduled' => $scheduled->count(),
                'completed' => $completed->count(),
                'rate' => $scheduled->count() === 0 ? null : round($completed->count() / $scheduled->count() * 100),
            ];
            $cursor->addDay();
        }

        return view('calendar.index', compact('month', 'days'));
    }
}
