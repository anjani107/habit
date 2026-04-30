@extends('layouts.app')
@section('title', 'Habits')
@section('content')
<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
    <h1 class="text-2xl font-bold">All Habits</h1>
    <div class="flex gap-2">
        <a href="{{ route('habits.index', ['archived' => request()->boolean('archived') ? 0 : 1]) }}"
           class="px-3 py-2 text-sm border border-slate-200 rounded-lg hover:bg-slate-50">
            {{ request()->boolean('archived') ? 'Active' : 'Archived' }}
        </a>
        <a href="{{ route('habits.create') }}"
           class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-lg text-sm font-medium">+ New Habit</a>
    </div>
</div>

@if($habits->isEmpty())
    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
        <p class="text-slate-500 mb-4">{{ request()->boolean('archived') ? 'Nothing archived.' : 'No habits yet. Create your first one!' }}</p>
    </div>
@else
    <div class="grid md:grid-cols-2 gap-3">
        @foreach($habits as $habit)
            <a href="{{ route('habits.show', $habit) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-brand-500 hover:shadow-sm transition block">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-semibold flex-shrink-0"
                         style="background: {{ $habit->color }}">
                        {{ strtoupper(substr($habit->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-medium">{{ $habit->name }}</span>
                            @if($habit->category)
                                <span class="text-xs px-2 py-0.5 rounded-full"
                                      style="background: {{ $habit->category->color }}20; color: {{ $habit->category->color }}">
                                    {{ $habit->category->name }}
                                </span>
                            @endif
                        </div>
                        @if($habit->description)
                            <p class="text-sm text-slate-500 mt-1 line-clamp-1">{{ $habit->description }}</p>
                        @endif
                        <div class="flex items-center gap-4 mt-3 text-xs text-slate-500">
                            <span>🔥 <strong class="text-slate-900">{{ $habit->current_streak }}</strong> current</span>
                            <span>🏆 <strong class="text-slate-900">{{ $habit->best_streak }}</strong> best</span>
                            <span>📊 <strong class="text-slate-900">{{ $habit->completion_rate }}%</strong> last 30d</span>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
