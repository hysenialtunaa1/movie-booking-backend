<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Movie Booking')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#050607] text-white">
    {{-- TOP BAR (USER) --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-black/50 backdrop-blur">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('movies.index') }}" class="flex items-center gap-3 font-semibold tracking-wide">
                <span class="text-xl">🎬</span>
                <span>Movie Booking</span>
            </a>

            <nav class="flex items-center gap-6 text-white/80">
                <a href="{{ route('movies.index') }}" class="hover:text-white">Movies</a>

                @auth
                    <span class="text-white/60">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-300 hover:text-red-200">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-white">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <footer class="border-t border-white/10 py-8 text-center text-white/50">
        © {{ date('Y') }} Movie Booking
    </footer>
</body>
</html>
