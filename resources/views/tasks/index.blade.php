@extends('layouts.app')
@section('title', 'Tasks')
@section('content')
<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
    <h1 class="text-2xl font-bold">Tasks</h1>
</div>

<!-- Filters -->
<div class="flex gap-2 mb-6 overflow-x-auto pb-1">
    @foreach(['today' => 'Today', 'upcoming' => 'Upcoming', 'overdue' => 'Overdue', 'completed' => 'Completed', 'all' => 'All'] as $val => $label)
        <a href="{{ route('tasks.index', ['filter' => $val]) }}"
           class="px-3 py-1.5 text-sm rounded-full whitespace-nowrap
                  {{ $filter === $val ? 'bg-brand-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<!-- New task form -->
<form method="POST" action="{{ route('tasks.store') }}" class="bg-white rounded-2xl border border-slate-200 p-4 mb-6">
    @csrf
    <div class="grid md:grid-cols-12 gap-2">
        <input name="title" required placeholder="What needs doing?"
               class="md:col-span-5 px-3 py-2 border border-slate-300 rounded-lg">
        <select name="category_id" class="md:col-span-2 px-3 py-2 border border-slate-300 rounded-lg">
            <option value="">Category…</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="priority" class="md:col-span-1 px-3 py-2 border border-slate-300 rounded-lg">
            <option value="low">Low</option>
            <option value="normal" selected>Normal</option>
            <option value="high">High</option>
        </select>
        <input type="date" name="due_date" value="{{ now()->toDateString() }}" class="md:col-span-2 px-3 py-2 border border-slate-300 rounded-lg">
        <input type="time" name="due_time" class="md:col-span-1 px-3 py-2 border border-slate-300 rounded-lg">
        <button class="md:col-span-1 bg-brand-600 hover:bg-brand-700 text-white rounded-lg font-medium">Add</button>
    </div>
</form>

@if($tasks->isEmpty())
    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
        No tasks here.
    </div>
@else
    <div class="space-y-2">
        @foreach($tasks as $task)
            <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-4">
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center
                                   {{ $task->is_completed ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-slate-300 hover:border-brand-500' }}">
                        @if($task->is_completed) ✓ @endif
                    </button>
                </form>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-medium {{ $task->is_completed ? 'line-through text-slate-400' : '' }}">{{ $task->title }}</span>
                        @if($task->priority === 'high')
                            <span class="text-xs px-2 py-0.5 bg-red-100 text-red-700 rounded-full">High</span>
                        @elseif($task->priority === 'low')
                            <span class="text-xs px-2 py-0.5 bg-slate-100 text-slate-600 rounded-full">Low</span>
                        @endif
                        @if($task->category)
                            <span class="text-xs px-2 py-0.5 rounded-full"
                                  style="background: {{ $task->category->color }}20; color: {{ $task->category->color }}">
                                {{ $task->category->name }}
                            </span>
                        @endif
                    </div>
                    @if($task->due_date)
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $task->due_date->format('M j, Y') }}
                            @if($task->due_time) at {{ \Carbon\Carbon::parse($task->due_time)->format('g:i A') }} @endif
                        </div>
                    @endif
                </div>

                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                    @csrf @method('DELETE')
                    <button class="text-slate-400 hover:text-red-500 p-1">✕</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
