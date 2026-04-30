@extends('layouts.app')
@section('title', 'Calendar')
@section('content')
@php
    $prev = $month->copy()->subMonth()->startOfMonth()->toDateString();
    $next = $month->copy()->addMonth()->startOfMonth()->toDateString();
@endphp

<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
    <h1 class="text-2xl font-bold">{{ $month->format('F Y') }}</h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('calendar.index', ['month' => $prev]) }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50">←</a>
        <a href="{{ route('calendar.index') }}" class="px-3 py-2 text-sm rounded-lg border border-slate-200 hover:bg-slate-50">This month</a>
        <a href="{{ route('calendar.index', ['month' => $next]) }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50">→</a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-3 md:p-6">
    <div class="grid grid-cols-7 gap-1 mb-2 text-xs text-slate-500 font-medium text-center">
        @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d)
            <div class="py-2">{{ $d }}</div>
        @endforeach
    </div>
    <div class="grid grid-cols-7 gap-1">
        @foreach($days as $d)
            @php
                $rate = $d['rate'];
                $intensity = $rate === null ? '' : ($rate >= 80 ? 'bg-emerald-500 text-white' :
                              ($rate >= 50 ? 'bg-emerald-300' :
                              ($rate > 0 ? 'bg-emerald-100' : 'bg-red-50')));
            @endphp
            <a href="{{ route('dashboard', ['date' => $d['date']->toDateString()]) }}"
               class="aspect-square rounded-lg p-1.5 md:p-2 text-xs md:text-sm flex flex-col justify-between
                      {{ $d['in_month'] ? '' : 'opacity-40' }}
                      {{ $d['is_today'] ? 'ring-2 ring-brand-500' : '' }}
                      {{ $intensity ?: 'bg-slate-50' }}">
                <span class="font-medium">{{ $d['date']->day }}</span>
                @if($d['scheduled'] > 0)
                    <span class="text-[10px] opacity-80">{{ $d['completed'] }}/{{ $d['scheduled'] }}</span>
                @endif
            </a>
        @endforeach
    </div>
</div>

<div class="flex items-center gap-4 mt-4 text-xs text-slate-500">
    <span class="flex items-center gap-1"><span class="w-3 h-3 bg-emerald-500 rounded"></span> ≥ 80%</span>
    <span class="flex items-center gap-1"><span class="w-3 h-3 bg-emerald-300 rounded"></span> ≥ 50%</span>
    <span class="flex items-center gap-1"><span class="w-3 h-3 bg-emerald-100 rounded"></span> &lt; 50%</span>
    <span class="flex items-center gap-1"><span class="w-3 h-3 bg-red-50 rounded"></span> 0%</span>
</div>
@endsection
