@extends('layouts.app')
@section('title', 'Edit habit')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Edit Habit</h1>
        <a href="{{ route('habits.show', $habit) }}" class="text-sm text-slate-500">← Back</a>
    </div>
    <form method="POST" action="{{ route('habits.update', $habit) }}" class="bg-white rounded-2xl border border-slate-200 p-6">
        @csrf @method('PUT')
        @include('habits._form')
        <div class="border-t border-slate-200 mt-6 pt-4 flex justify-between">
            <div class="flex gap-2">
                <form method="POST" action="{{ route('habits.archive', $habit) }}" onsubmit="return confirm('Archive this habit?')">
                    @csrf @method('PATCH')
                    <button class="px-4 py-2 text-sm rounded-lg border border-slate-200">{{ $habit->is_archived ? 'Restore' : 'Archive' }}</button>
                </form>
                <form method="POST" action="{{ route('habits.destroy', $habit) }}" onsubmit="return confirm('Delete this habit and all its history?')">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 text-sm rounded-lg border border-red-200 text-red-600">Delete</button>
                </form>
            </div>
            <button class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm rounded-lg font-medium">Save</button>
        </div>
    </form>
</div>
@endsection
