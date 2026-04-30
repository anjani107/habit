@extends('layouts.app')
@section('title', 'New habit')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">New Habit</h1>
        <a href="{{ route('habits.index') }}" class="text-sm text-slate-500">← Back</a>
    </div>
    <form method="POST" action="{{ route('habits.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6">
        @csrf
        @include('habits._form')
        <div class="border-t border-slate-200 mt-6 pt-4 flex justify-end gap-2">
            <a href="{{ route('habits.index') }}" class="px-4 py-2 text-sm rounded-lg border border-slate-200">Cancel</a>
            <button class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm rounded-lg font-medium">Create</button>
        </div>
    </form>
</div>
@endsection
