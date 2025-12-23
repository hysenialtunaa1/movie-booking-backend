@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 overflow-hidden">
            <div class="aspect-[3/4] bg-white/5">
                @if(!empty($movie->poster_path))
                    <img src="{{ asset('storage/'.$movie->poster_path) }}" class="h-full w-full object-cover" alt="poster">
                @else
                    <div class="h-full w-full grid place-items-center text-white/50">No Poster</div>
                @endif
            </div>
        </div>
    </div>

    <div class="lg:col-span-2">
        <h1 class="text-4xl font-bold">{{ $movie->title }}</h1>

        <div class="mt-3 flex flex-wrap gap-3 text-sm text-white/70">
            <span class="px-3 py-1 rounded-xl bg-white/5 ring-1 ring-white/10">
                ⏱ {{ (int)$movie->duration_minutes }} min
            </span>

            @if(!is_null($movie->rating))
            <span class="px-3 py-1 rounded-xl bg-emerald-500/15 text-emerald-200 ring-1 ring-emerald-400/20">
                ⭐ {{ $movie->rating }}
            </span>
            @endif

            <span class="px-3 py-1 rounded-xl bg-white/5 ring-1 ring-white/10">
                💶 € {{ number_format((float)$movie->price, 2) }}
            </span>
        </div>

        @if(!empty($movie->description))
            <p class="mt-6 text-white/80 leading-7">{{ $movie->description }}</p>
        @endif

        <div class="mt-8 rounded-2xl bg-white/5 ring-1 ring-white/10 p-5">
            <a href="{{ route('user.showtimes.index', $movie) }}"
   class="inline-flex mt-4 items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 ring-1 ring-emerald-400/25 text-emerald-200">
  Choose showtime →
</a>

            <a href="{{ route('movies.index') }}"
               class="inline-flex mt-4 items-center gap-2 px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 ring-1 ring-white/10">
                ← Back to Movies
            </a>
        </div>
    </div>
</div>
@endsection
