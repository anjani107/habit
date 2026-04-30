<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HabitLogController extends Controller
{
    public function store(Request $request, Habit $habit)
    {
        abort_if($habit->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'log_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['completed', 'skipped', 'failed', 'partial'])],
            'value' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        HabitLog::updateOrCreate(
            [
                'habit_id' => $habit->id,
                'log_date' => $data['log_date'],
            ],
            [
                'status' => $data['status'],
                'value' => $data['value'] ?? null,
                'note' => $data['note'] ?? null,
            ]
        );

        return back()->with('status', 'Logged.');
    }

    public function toggle(Request $request, Habit $habit)
    {
        abort_if($habit->user_id !== $request->user()->id, 403);

        $date = Carbon::parse($request->input('date', Carbon::today()));
        $existing = $habit->logFor($date);

        if ($habit->type === 'yes_no') {
            if ($existing && $existing->status === 'completed') {
                $existing->delete();
            } else {
                HabitLog::updateOrCreate(
                    ['habit_id' => $habit->id, 'log_date' => $date->toDateString()],
                    ['status' => 'completed', 'value' => null]
                );
            }
        } else {
            // for numeric/timer use the value from the request
            $value = (float)$request->input('value', 0);
            if ($value <= 0 && $existing) {
                $existing->delete();
            } else {
                HabitLog::updateOrCreate(
                    ['habit_id' => $habit->id, 'log_date' => $date->toDateString()],
                    [
                        'status' => $value > 0 ? 'completed' : 'partial',
                        'value' => $value,
                    ]
                );
            }
        }

        return back();
    }

    public function destroy(Request $request, HabitLog $log)
    {
        abort_if($log->habit->user_id !== $request->user()->id, 403);
        $log->delete();
        return back();
    }
}
