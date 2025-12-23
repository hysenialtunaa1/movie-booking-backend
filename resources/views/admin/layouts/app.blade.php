<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin — Movie Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-black via-black to-emerald-900/80 text-white">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-black/40 border-r border-white/10 backdrop-blur-xl flex flex-col">
        <div class="p-6 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-500/20 ring-1 ring-emerald-400/30 grid place-items-center">
                    <span class="font-bold text-emerald-300">MB</span>
                </div>
                <div>
                    <p class="font-semibold leading-4">Movie Booking</p>
                    <p class="text-xs text-white/60">Admin Panel</p>
                </div>
            </a>
        </div>

        @php
            $link = 'flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-white/80 hover:bg-white/5 transition';
            $active = 'bg-white/10 text-white ring-1 ring-white/10';
        @endphp

        <nav class="p-4 space-y-1 flex-1">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ $link }} {{ request()->routeIs('admin.dashboard') ? $active : '' }}">
                📊 Dashboard
            </a>

            <a href="{{ route('admin.movies.index') }}"
               class="{{ $link }} {{ request()->routeIs('admin.movies.*') ? $active : '' }}">
                🎬 Movies
            </a>

            <a href="{{ route('admin.theatres.index') }}"
               class="{{ $link }} {{ request()->routeIs('admin.theatres.*') ? $active : '' }}">
                🏢 Theatres
            </a>

            <a href="{{ route('admin.auditoriums.index') }}"
               class="{{ $link }} {{ request()->routeIs('admin.auditoriums.*') ? $active : '' }}">
                🪑 Auditoriums
            </a>

            {{-- këto i shtojmë më vonë --}}
            <a href="#" class="{{ $link }}">⏰ Showtimes</a>
            <a href="#" class="{{ $link }}">🎟️ Bookings</a>
            <a href="#" class="{{ $link }}">💳 Payments</a>
            <a href="#" class="{{ $link }}">👤 Users</a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="rounded-xl bg-white/5 p-4 ring-1 ring-white/10">
                <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-white/60">{{ auth()->user()->email }}</p>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="w-full py-2 rounded-lg bg-red-500/20 text-red-200 hover:bg-red-500/30">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="flex-1">
        <header class="border-b border-white/10 bg-black/30 backdrop-blur-xl px-8 py-5">
            <h1 class="text-lg font-semibold">@yield('title', 'Admin')</h1>
        </header>

        <div class="p-8">
            @yield('content')
        </div>
    </main>

</div>
</body>
</html>
