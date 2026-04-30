@extends('layouts.app')
@section('title', 'Today')
@section('content')
@php
    $prev = $date->copy()->subDay()->toDateString();
    $next = $date->copy()->addDay()->toDateString();
@endphp

<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-bold">{{ $date->isToday() ? 'Today' : $date->format('l') }}</h1>
        <p class="text-slate-500">{{ $date->format('F j, Y') }}</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('dashboard', ['date' => $prev]) }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50">←</a>
        <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm rounded-lg border border-slate-200 hover:bg-slate-50">Today</a>
        <a href="{{ route('dashboard', ['date' => $next]) }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50">→</a>
    </div>
</div>

<!-- Progress overview -->
<div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6">
    <div class="flex items-center justify-between mb-3">
        <div>
            <div class="text-sm text-slate-500">Daily progress</div>
            <div class="text-2xl font-bold">{{ $completed }} / {{ $totalScheduled }}</div>
        </div>
        <div class="text-right">
            <div class="text-3xl font-bold text-brand-600">{{ $progress }}%</div>
            <div class="text-xs text-slate-500">complete</div>
        </div>
    </div>
    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
        <div class="h-full bg-gradient-to-r from-brand-500 to-brand-700 transition-all" style="width: {{ $progress }}%"></div>
    </div>
</div>

<!-- Habits -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-lg font-semibold">Habits</h2>
        <a href="{{ route('habits.create') }}" class="text-sm text-brand-600 font-medium">+ New habit</a>
    </div>

    @if($habits->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
            <p class="text-slate-500 mb-3">No habits scheduled.</p>
            <a href="{{ route('habits.create') }}" class="inline-block px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium">Create your first habit</a>
        </div>
    @else
        <div class="space-y-2">
            @foreach($habits as $habit)
                @php
                    $completed = $habit->isCompletedOn($date);
                    $log = $habit->todayLog;
                @endphp
                <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-4 hover:border-slate-300 transition">
                    <!-- Icon / color -->
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-semibold flex-shrink-0"
                         style="background: {{ $habit->color }}">
                        {{ strtoupper(substr($habit->name, 0, 1)) }}
                    </div>

                    <!-- Name + meta -->
                    <a href="{{ route('habits.show', $habit) }}" class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-medium {{ $completed ? 'line-through text-slate-400' : '' }}">{{ $habit->name }}</span>
                            @if($habit->category)
                                <span class="text-xs px-2 py-0.5 rounded-full"
                                      style="background: {{ $habit->category->color }}20; color: {{ $habit->category->color }}">
                                    {{ $habit->category->name }}
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-3">
                            @if($habit->type !== 'yes_no')
                                <span>Target: {{ rtrim(rtrim((string)$habit->target_value, '0'), '.') }} {{ $habit->unit }}</span>
                            @endif
                            @if($habit->today_streak > 0)
                                <span class="text-orange-600 font-medium">🔥 {{ $habit->today_streak }} day streak</span>
                            @endif
                            @if($log && $habit->type !== 'yes_no')
                                <span>Done: {{ rtrim(rtrim((string)$log->value, '0'), '.') }} {{ $habit->unit }}</span>
                            @endif
                        </div>
                    </a>

                    <!-- Action -->
                    @if($habit->type === 'yes_no')
                        <form method="POST" action="{{ route('habits.toggle', $habit) }}">
                            @csrf
                            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                            <button type="submit"
                                    class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition
                                           {{ $completed ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-slate-300 hover:border-brand-500' }}">
                                @if($completed) ✓ @endif
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('habits.toggle', $habit) }}" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                            <input type="number" step="0.01" min="0" name="value"
                                   value="{{ $log?->value ?? '' }}" placeholder="0"
                                   class="w-20 px-2 py-1.5 text-sm border border-slate-300 rounded-lg">
                            <button type="submit"
                                    class="px-3 py-1.5 text-sm rounded-lg
                                           {{ $completed ? 'bg-emerald-500 text-white' : 'bg-brand-600 text-white' }}">
                                {{ $completed ? '✓ Done' : 'Log' }}
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Tasks for today -->
<div class="mb-6">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-lg font-semibold">Tasks</h2>
        <a href="{{ route('tasks.index') }}" class="text-sm text-brand-600 font-medium">All tasks →</a>
    </div>

    @if($tasks->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-5 text-center text-sm text-slate-500">
            No tasks for this day.
        </div>
    @else
        <div class="space-y-2">
            @foreach($tasks as $task)
                <div class="bg-white rounded-xl border border-slate-200 p-3 flex items-center gap-3">
                    <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="w-6 h-6 rounded border-2 flex items-center justify-center
                                       {{ $task->is_completed ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-slate-300' }}">
                            @if($task->is_completed) ✓ @endif
                        </button>
                    </form>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium {{ $task->is_completed ? 'line-through text-slate-400' : '' }}">{{ $task->title }}</div>
                        @if($task->due_time)
                            <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($task->due_time)->format('g:i A') }}</div>
                        @endif
                    </div>
                    @if($task->priority === 'high')
                        <span class="text-xs px-2 py-0.5 bg-red-100 text-red-700 rounded-full">High</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
