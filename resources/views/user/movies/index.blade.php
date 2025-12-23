@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold">Now Showing</h1>
    <p class="text-white/60 mt-1">Pick a movie and book your seats.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($movies as $movie)
        <a href="{{ route('movies.show', $movie) }}"
           class="group rounded-2xl bg-white/5 ring-1 ring-white/10 overflow-hidden hover:bg-white/10 transition">
            <div class="aspect-[3/4] bg-white/5 overflow-hidden">
                @if(!empty($movie->poster_path))
                    <img src="{{ asset('storage/'.$movie->poster_path) }}"
                         class="h-full w-full object-cover group-hover:scale-[1.03] transition" alt="poster">
                @else
                    <div class="h-full w-full grid place-items-center text-white/50 text-sm">No Poster</div>
                @endif
            </div>

            <div class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="font-semibold leading-5">{{ $movie->title }}</h3>
                    @if(!is_null($movie->rating))
                        <span class="text-xs px-2 py-1 rounded-lg bg-emerald-500/15 text-emerald-200 ring-1 ring-emerald-400/20">
                            ⭐ {{ $movie->rating }}
                        </span>
                    @endif
                </div>

                <div class="mt-2 text-sm text-white/70 flex items-center justify-between">
                    <span>{{ (int) $movie->duration_minutes }} min</span>
                    <span class="text-emerald-200 font-semibold">€ {{ number_format((float)$movie->price, 2) }}</span>
                </div>

                @if(!empty($movie->release_date))
                    <div class="mt-2 text-xs text-white/50">
                        Release: {{ \Illuminate\Support\Carbon::parse($movie->release_date)->format('Y-m-d') }}
                    </div>
                @endif
            </div>
        </a>
    @empty
        <div class="text-white/60">No movies yet.</div>
    @endforelse
</div>

<div class="mt-10">
    {{ $movies->links() }}
</div>
@endsection
