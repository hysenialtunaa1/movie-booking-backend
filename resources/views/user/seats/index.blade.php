@extends('layouts.app')

@section('title', 'Select Seats')

@section('content')
<div class="max-w-6xl mx-auto text-white">
    <h1 class="text-3xl md:text-4xl font-bold">Select Seats</h1>

    <p class="text-white/60 mt-2">
        {{ $showtime->movie->title ?? 'Movie' }}
        • {{ optional($showtime->starts_at)->format('Y-m-d H:i') ?? $showtime->starts_at }}
        • {{ $showtime->auditorium->name ?? '—' }}
    </p>

    <form method="POST" action="{{ route('seats.reserve', $showtime) }}" class="mt-8">
        @csrf

        <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6 md:p-8">
            <div class="mb-4 text-center text-white/70 tracking-widest">SCREEN</div>
            <div class="h-1 w-full bg-white/10 rounded-full mb-8"></div>

            <div class="grid grid-cols-10 gap-3 justify-items-center">
                @foreach($seats as $seat)
                    @php $taken = in_array($seat->id, $reservedSeatIds ?? []); @endphp

                    <label class="relative">
                        <input
                            type="checkbox"
                            name="seat_ids[]"
                            value="{{ $seat->id }}"
                            class="peer sr-only"
                            {{ $taken ? 'disabled' : '' }}
                        >

                        <span
                            class="w-12 h-12 rounded-xl grid place-items-center text-xs font-semibold
                                   ring-1 transition select-none
                                   {{ $taken
                                        ? 'bg-white/5 text-white/30 ring-white/10 cursor-not-allowed'
                                        : 'bg-emerald-500/10 text-emerald-200 ring-emerald-400/25 hover:bg-emerald-500/20 cursor-pointer'
                                   }}
                                   peer-checked:bg-emerald-500 peer-checked:text-black peer-checked:ring-emerald-300"
                        >
                            {{ ($seat->row ?? '') . ($seat->number ?? '') }}
                        </span>
                    </label>
                @endforeach
            </div>

            @error('seat_ids')
                <div class="mt-4 text-red-300 text-sm">{{ $message }}</div>
            @enderror

            <div class="mt-8 flex items-center justify-between gap-4">
                <p class="text-white/60 text-sm">Tip: select seats then continue.</p>

                <button
                    type="submit"
                    class="rounded-xl bg-emerald-600 hover:bg-emerald-500 px-6 py-3 font-semibold text-black transition"
                >
                    Continue →
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
