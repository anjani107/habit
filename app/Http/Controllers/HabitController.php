<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HabitController extends Controller
{
    public function index(Request $request)
    {
        $habits = $request->user()->habits()
            ->with('category')
            ->where('is_archived', $request->boolean('archived'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $habits->each(function ($h) {
            $h->current_streak = $h->currentStreak();
            $h->best_streak = $h->bestStreak();
            $h->completion_rate = round($h->completionRate(30) * 100);
        });

        return view('habits.index', compact('habits'));
    }

    public function create(Request $request)
    {
        $categories = $request->user()->categories()->orderBy('name')->get();
        return view('habits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['user_id'] = $request->user()->id;
        Habit::create($data);
        return redirect()->route('habits.index')->with('status', 'Habit created.');
    }

    public function show(Request $request, Habit $habit)
    {
        $this->authorizeHabit($request, $habit);

        $habit->load('category');
        $habit->current_streak = $habit->currentStreak();
        $habit->best_streak = $habit->bestStreak();
        $habit->completion_rate_30 = round($habit->completionRate(30) * 100);
        $habit->completion_rate_365 = round($habit->completionRate(365) * 100);

        // Recent 90 days log map for the heatmap
        $start = Carbon::today()->subDays(89);
        $logs = $habit->logs()
            ->whereBetween('log_date', [$start, Carbon::today()])
            ->get()
            ->keyBy(fn ($l) => $l->log_date->toDateString());

        return view('habits.show', compact('habit', 'logs', 'start'));
    }

    public function edit(Request $request, Habit $habit)
    {
        $this->authorizeHabit($request, $habit);
        $categories = $request->user()->categories()->orderBy('name')->get();
        return view('habits.edit', compact('habit', 'categories'));
    }

    public function update(Request $request, Habit $habit)
    {
        $this->authorizeHabit($request, $habit);
        $habit->update($this->validateData($request));
        return redirect()->route('habits.show', $habit)->with('status', 'Habit updated.');
    }

    public function destroy(Request $request, Habit $habit)
    {
        $this->authorizeHabit($request, $habit);
        $habit->delete();
        return redirect()->route('habits.index')->with('status', 'Habit deleted.');
    }

    public function archive(Request $request, Habit $habit)
    {
        $this->authorizeHabit($request, $habit);
        $habit->update(['is_archived' => !$habit->is_archived]);
        return back()->with('status', $habit->is_archived ? 'Archived.' : 'Restored.');
    }

    private function authorizeHabit(Request $request, Habit $habit): void
    {
        abort_if($habit->user_id !== $request->user()->id, 403);
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'color' => ['nullable', 'string', 'max:7'],
            'icon' => ['nullable', 'string', 'max:50'],
            'type' => ['required', Rule::in(['yes_no', 'numeric', 'timer'])],
            'target_value' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:30'],
            'target_type' => ['required', Rule::in(['at_least', 'less_than', 'exactly', 'any'])],
            'frequency' => ['required', Rule::in(['daily', 'specific_days', 'x_per_week', 'x_per_month', 'every_x_days'])],
            'frequency_days' => ['nullable', 'array'],
            'frequency_days.*' => ['integer', 'between:1,7'],
            'frequency_count' => ['nullable', 'integer', 'min:1', 'max:31'],
            'frequency_interval' => ['nullable', 'integer', 'min:1', 'max:365'],
            'reminder_time' => ['nullable', 'date_format:H:i'],
            'priority' => ['required', Rule::in(['low', 'normal', 'high'])],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Defaults: belongs to current user already enforced via category check would be added
        // For yes_no, clear numeric fields
        if ($data['type'] === 'yes_no') {
            $data['target_value'] = null;
            $data['unit'] = null;
        }
        return $data;
    }
}
