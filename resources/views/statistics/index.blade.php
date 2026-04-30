@extends('layouts.app')
@section('title', 'Statistics')
@section('content')
<h1 class="text-2xl font-bold mb-6">Statistics</h1>

<!-- Top metrics -->
<div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Active habits</div>
        <div class="text-3xl font-bold mt-1">{{ $totalHabits }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="text-xs text-slate-500">Today's progress</div>
        <div class="text-3xl font-bold mt-1">{{ $totalCompletedToday }}/{{ $totalScheduledToday }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4 col-span-2 md:col-span-1">
        <div class="text-xs text-slate-500">Completion %</div>
        <div class="text-3xl font-bold mt-1">{{ $totalScheduledToday === 0 ? 0 : round($totalCompletedToday/$totalScheduledToday*100) }}%</div>
    </div>
</div>

<!-- Weekday breakdown -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-6">
    <h2 class="font-semibold mb-4">Day-of-week performance (last 30 days)</h2>
    @php $names = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun']; @endphp
    <div class="space-y-3">
        @foreach($names as $d => $name)
            <div class="flex items-center gap-3">
                <span class="w-10 text-sm text-slate-500">{{ $name }}</span>
                <div class="flex-1 h-6 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-brand-500 to-brand-700 rounded-full" style="width: {{ $weekdayRates[$d] }}%"></div>
                </div>
                <span class="w-12 text-sm font-medium text-right">{{ $weekdayRates[$d] }}%</span>
            </div>
        @endforeach
    </div>
</div>

<!-- Habit table -->
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="font-semibold">Per-habit breakdown</h2>
    </div>
    @if($stats->isEmpty())
        <div class="p-10 text-center text-slate-500">No habits to show.</div>
    @else
        <table class="w-full">
            <thead class="text-xs text-slate-500 uppercase bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left">Habit</th>
                    <th class="px-3 py-3 text-center">Streak</th>
                    <th class="px-3 py-3 text-center">Best</th>
                    <th class="px-3 py-3 text-center">30d</th>
                    <th class="px-3 py-3 text-center">1y</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-slate-100">
                @foreach($stats as $row)
                    <tr>
                        <td class="px-6 py-3">
                            <a href="{{ route('habits.show', $row['habit']) }}" class="flex items-center gap-2 hover:underline">
                                <span class="w-3 h-3 rounded-full" style="background: {{ $row['habit']->color }}"></span>
                                {{ $row['habit']->name }}
                            </a>
                        </td>
                        <td class="px-3 py-3 text-center">🔥 {{ $row['current_streak'] }}</td>
                        <td class="px-3 py-3 text-center">{{ $row['best_streak'] }}</td>
                        <td class="px-3 py-3 text-center">{{ $row['rate_30'] }}%</td>
                        <td class="px-3 py-3 text-center">{{ $row['rate_365'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
