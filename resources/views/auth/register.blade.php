@extends('layouts.app')
@section('title', 'Create account')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 to-brand-50 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex w-12 h-12 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 items-center justify-center text-white font-bold text-xl mb-3">H</div>
            <h1 class="text-2xl font-bold">Start your journey</h1>
            <p class="text-slate-500 mt-1">Build better habits, every day</p>
        </div>
        <form method="POST" action="{{ route('register') }}" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Name</label>
                <input name="name" required value="{{ old('name') }}"
                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand-500">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input name="email" type="email" required value="{{ old('email') }}"
                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand-500">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input name="password" type="password" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand-500">
                @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Confirm password</label>
                <input name="password_confirmation" type="password" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand-500">
            </div>
            <button class="w-full py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-medium">Create account</button>
            <p class="text-sm text-center text-slate-500">
                Have an account? <a href="{{ route('login') }}" class="text-brand-600 font-medium">Sign in</a>
            </p>
        </form>
    </div>
</div>
@endsection
