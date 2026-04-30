<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Habit Tracker')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://unpkg.com/lucide-static@latest/font/lucide.css">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .lucide { font-family: 'lucide'; font-style: normal; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff', 100: '#e0e7ff', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca'
                        }
                    }
                }
            }
        }
    </script>
    @stack('head')
</head>
<body class="h-full text-slate-800">
    @auth
    <div class="flex min-h-full">
        <!-- Sidebar -->
        <aside class="hidden md:flex md:flex-col md:w-60 bg-white border-r border-slate-200 px-4 py-6">
            <div class="flex items-center gap-2 mb-8 px-2">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white font-bold">H</div>
                <span class="font-semibold text-lg">Habitly</span>
            </div>
            <nav class="flex-1 space-y-1">
                @php
                    $links = [
                        ['name' => 'Today', 'route' => 'dashboard', 'icon' => 'calendar-check'],
                        ['name' => 'Habits', 'route' => 'habits.index', 'icon' => 'repeat'],
                        ['name' => 'Tasks', 'route' => 'tasks.index', 'icon' => 'check-square'],
                        ['name' => 'Calendar', 'route' => 'calendar.index', 'icon' => 'calendar'],
                        ['name' => 'Statistics', 'route' => 'statistics.index', 'icon' => 'bar-chart-3'],
                        ['name' => 'Categories', 'route' => 'categories.index', 'icon' => 'folder'],
                    ];
                @endphp
                @foreach($links as $link)
                    @php $active = request()->routeIs($link['route']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ $active ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50' }}">
                        <i class="lucide" data-lucide="{{ $link['icon'] }}">●</i>
                        {{ $link['name'] }}
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-slate-200 pt-4 mt-4">
                <div class="px-3 py-2 text-sm">
                    <div class="font-medium text-slate-900">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-50">
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile top bar -->
        <div class="md:hidden fixed top-0 inset-x-0 bg-white border-b border-slate-200 z-30 px-4 py-3 flex items-center justify-between">
            <span class="font-semibold">Habitly</span>
            <details class="relative">
                <summary class="list-none cursor-pointer p-1">☰</summary>
                <div class="absolute right-0 top-full mt-2 bg-white border border-slate-200 rounded-lg shadow-lg w-48 py-2">
                    @foreach($links as $link)
                        <a href="{{ route($link['route']) }}" class="block px-4 py-2 text-sm hover:bg-slate-50">{{ $link['name'] }}</a>
                    @endforeach
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left px-4 py-2 text-sm hover:bg-slate-50">Sign out</button>
                    </form>
                </div>
            </details>
        </div>

        <!-- Main -->
        <main class="flex-1 px-4 md:px-8 py-6 md:py-10 mt-14 md:mt-0 max-w-6xl mx-auto w-full">
            @if(session('status'))
                <div class="mb-4 px-4 py-3 bg-emerald-50 text-emerald-800 rounded-lg text-sm border border-emerald-200">
                    {{ session('status') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @else
        @yield('content')
    @endauth

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
