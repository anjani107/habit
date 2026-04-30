@extends('layouts.app')
@section('title', $habit->name)
@section('content')
<div class="flex items-start justify-between mb-6 flex-wrap gap-3">
    <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-xl"
             style="background: {{ $habit->color }}">
            {{ strtoupper(substr($habit->name, 0, 1)) }}
        </div>
        <div>
            <h1 class="text-2xl font-bold">{{ $habit->name }}</h1>
            @if($habit->description)
                <p class="text-slate-500">{{ $habit->description }}</p>
            @endif
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('habits.edit', $habit) }}" class="px-4 py-2 text-sm border border-slate-200 rounded-lg">Edit</a>
        <a href="{{ route('habits.index') }}" class="px-4 py-2 text-sm border border-slate-200 rounded-lg">← Back</a>
    </div>
</div>

<!-- Stats grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Current streak</div>
        <div class="text-2xl font-bold mt-1">🔥 {{ $habit->current_streak }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Best streak</div>
        <div class="text-2xl font-bold mt-1">🏆 {{ $habit->best_streak }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Last 30 days</div>
        <div class="text-2xl font-bold mt-1">{{ $habit->completion_rate_30 }}%</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Last year</div>
        <div class="text-2xl font-bold mt-1">{{ $habit->completion_rate_365 }}%</div>
    </div>
</div>

<!-- 90-day grid (heatmap) -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">
    <h2 class="font-semibold mb-4">Last 90 days</h2>
    <div class="grid gap-1" style="grid-template-columns: repeat(15, 1fr); max-width: 100%;">
        @php $cursor = $start->copy(); @endphp
        @while($cursor->lte(\Carbon\Carbon::today()))
            @php
                $key = $cursor->toDateString();
                $log = $logs->get($key);
                $scheduled = $habit->isScheduledFor($cursor);
                $completed = $habit->isCompletedOn($cursor);
                $color = !$scheduled ? 'bg-slate-100' : ($completed ? 'bg-emerald-500' : ($log ? 'bg-red-200' : 'bg-slate-200'));
            @endphp
            <div class="aspect-square rounded {{ $color }}" title="{{ $cursor->format('M j') }} — {{ $completed ? 'Done' : ($scheduled ? 'Missed' : 'Not scheduled') }}"></div>
            @php $cursor->addDay(); @endphp
        @endwhile
    </div>
    <div class="flex items-center gap-4 mt-4 text-xs text-slate-500">
        <span class="flex items-center gap-1"><span class="w-3 h-3 bg-emerald-500 rounded"></span> Done</span>
        <span class="flex items-center gap-1"><span class="w-3 h-3 bg-slate-200 rounded"></span> Missed</span>
        <span class="flex items-center gap-1"><span class="w-3 h-3 bg-slate-100 rounded"></span> Off-day</span>
    </div>
</div>

<!-- Detail card -->
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <h2 class="font-semibold mb-3">Details</h2>
    <dl class="grid grid-cols-2 gap-y-3 text-sm">
        <dt class="text-slate-500">Type</dt>
        <dd class="font-medium">{{ ucfirst(str_replace('_', '/', $habit->type)) }}</dd>

        @if($habit->type !== 'yes_no')
            <dt class="text-slate-500">Target</dt>
            <dd class="font-medium">{{ str_replace('_', ' ', $habit->target_type) }} {{ rtrim(rtrim((string)$habit->target_value, '0'), '.') }} {{ $habit->unit }}</dd>
        @endif

        <dt class="text-slate-500">Frequency</dt>
        <dd class="font-medium">
            @switch($habit->frequency)
                @case('daily') Every day @break
                @case('specific_days')
                    @php $names = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']; @endphp
                    {{ collect($habit->frequency_days)->map(fn($d) => $names[$d-1])->implode(', ') }}
                    @break
                @case('x_per_week') {{ $habit->frequency_count }}× per week @break
                @case('x_per_month') {{ $habit->frequency_count }}× per month @break
                @case('every_x_days') Every {{ $habit->frequency_interval }} days @break
            @endswitch
        </dd>

        <dt class="text-slate-500">Category</dt>
        <dd class="font-medium">{{ $habit->category?->name ?? '—' }}</dd>

        <dt class="text-slate-500">Started</dt>
        <dd class="font-medium">{{ $habit->start_date->format('M j, Y') }}</dd>

        @if($habit->reminder_time)
            <dt class="text-slate-500">Reminder</dt>
            <dd class="font-medium">{{ \Carbon\Carbon::parse($habit->reminder_time)->format('g:i A') }}</dd>
        @endif
    </dl>
</div>
@endsection
