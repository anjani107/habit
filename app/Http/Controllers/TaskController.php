<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'today');
        $query = $request->user()->tasks()->with('category');

        switch ($filter) {
            case 'today':
                $query->whereDate('due_date', Carbon::today());
                break;
            case 'upcoming':
                $query->whereDate('due_date', '>', Carbon::today());
                break;
            case 'overdue':
                $query->whereDate('due_date', '<', Carbon::today())->where('is_completed', false);
                break;
            case 'completed':
                $query->where('is_completed', true);
                break;
            case 'all':
            default:
                break;
        }

        $tasks = $query->orderBy('is_completed')
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get();

        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'filter', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $request->user()->tasks()->create($data);
        return back()->with('status', 'Task created.');
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->user_id !== $request->user()->id, 403);
        $task->update($this->validateData($request));
        return back()->with('status', 'Task updated.');
    }

    public function toggle(Request $request, Task $task)
    {
        abort_if($task->user_id !== $request->user()->id, 403);
        $task->update([
            'is_completed' => !$task->is_completed,
            'completed_at' => $task->is_completed ? null : now(),
        ]);
        return back();
    }

    public function destroy(Request $request, Task $task)
    {
        abort_if($task->user_id !== $request->user()->id, 403);
        $task->delete();
        return back()->with('status', 'Task deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'priority' => ['required', Rule::in(['low', 'normal', 'high'])],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'is_recurring' => ['boolean'],
            'recurrence_type' => ['nullable', Rule::in(['daily', 'weekly', 'monthly', 'yearly'])],
            'recurrence_interval' => ['nullable', 'integer', 'min:1'],
        ]);
    }
}
