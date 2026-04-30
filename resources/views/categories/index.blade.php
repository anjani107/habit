@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<h1 class="text-2xl font-bold mb-6">Categories</h1>

<form method="POST" action="{{ route('categories.store') }}" class="bg-white rounded-2xl border border-slate-200 p-4 mb-6">
    @csrf
    <div class="grid md:grid-cols-12 gap-2">
        <input name="name" required placeholder="Category name"
               class="md:col-span-7 px-3 py-2 border border-slate-300 rounded-lg">
        <input name="color" type="color" value="#6366f1"
               class="md:col-span-2 h-10 border border-slate-300 rounded-lg cursor-pointer w-full">
        <input name="icon" placeholder="icon (optional)"
               class="md:col-span-2 px-3 py-2 border border-slate-300 rounded-lg">
        <button class="md:col-span-1 bg-brand-600 hover:bg-brand-700 text-white rounded-lg font-medium">Add</button>
    </div>
</form>

@if($categories->isEmpty())
    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
        No categories yet.
    </div>
@else
    <div class="grid md:grid-cols-2 gap-3">
        @foreach($categories as $cat)
            <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg" style="background: {{ $cat->color }}"></div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium">{{ $cat->name }}</div>
                    <div class="text-xs text-slate-500">{{ $cat->habits_count }} habits, {{ $cat->tasks_count }} tasks</div>
                </div>
                <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Delete category? Habits & tasks will be uncategorized.')">
                    @csrf @method('DELETE')
                    <button class="text-slate-400 hover:text-red-500 p-1">✕</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
