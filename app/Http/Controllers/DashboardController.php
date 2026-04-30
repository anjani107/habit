<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date')
            ? Carbon::parse($request->query('date'))
            : Carbon::today();

        $user = $request->user();

        $habits = $user->habits()
            ->where('is_archived', false)
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->filter(fn ($h) => $h->isScheduledFor($date))
            ->values();

        // Attach today's log for each habit
        $habits->each(function ($habit) use ($date) {
            $habit->setRelation('todayLog', $habit->logFor($date));
            $habit->today_streak = $habit->currentStreak();
        });

        $tasks = $user->tasks()
            ->whereDate('due_date', $date)
            ->orderBy('priority', 'desc')
            ->orderBy('due_time')
            ->get();

        $totalScheduled = $habits->count();
        $completed = $habits->filter(fn ($h) => $h->isCompletedOn($date))->count();
        $progress = $totalScheduled === 0 ? 0 : round(($completed / $totalScheduled) * 100);

        return view('dashboard', compact(
            'habits', 'tasks', 'date', 'totalScheduled', 'completed', 'progress'
        ));
    }
}
