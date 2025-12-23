@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 text-white">
    <h1 class="text-4xl font-bold">{{ $movie->title }}</h1>
    <p class="text-white/70 mt-2">Choose a showtime</p>

    <div class="mt-8 space-y-3">
        @forelse($showtimes as $st)
            <a href="{{ route('seats.index', $st) }}"
               class="block rounded-2xl bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-6 py-4 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-lg font-semibold">
                            {{ optional($st->starts_at)->format('Y-m-d H:i') ?? $st->starts_at }}
                        </div>
                        <div class="text-white/60 text-sm">
                            Auditorium: {{ $st->auditorium->name ?? '—' }}
                        </div>
                    </div>

                    <div class="text-emerald-300 font-bold">
                        € {{ number_format((float)$st->price, 2) }}
                    </div>
                </div>
            </a>
        @empty
            <div class="text-white/60">No showtimes yet.</div>
        @endforelse
    </div>

    <div class="mt-10">
        <a href="{{ route('movies.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-4 py-2">
            ← Back to Movies
        </a>
    </div>
</div>
@endsection
