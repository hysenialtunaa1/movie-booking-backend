@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-2">
        Checkout — {{ $showtime->movie->title ?? 'Showtime' }}
    </h1>

    <p class="text-gray-600 mb-6">
        Select seats and continue.
    </p>

    <form method="POST" action="{{ route('checkout.store', $showtime) }}">
        @csrf

        <div class="bg-white rounded-xl shadow p-6">
            <div class="grid grid-cols-10 gap-2">
                @foreach(($showtime->auditorium->seats ?? []) as $seat)
                    @php
                        $isTaken = in_array($seat->id, $takenSeatIds);
                    @endphp

                    <label class="block">
                        <input
                            type="checkbox"
                            name="seat_ids[]"
                            value="{{ $seat->id }}"
                            class="hidden peer"
                            {{ $isTaken ? 'disabled' : '' }}
                        />
                        <div class="text-center text-xs rounded-md px-2 py-2
                            ring-1 ring-gray-200
                            peer-checked:bg-emerald-600 peer-checked:text-white
                            {{ $isTaken ? 'bg-gray-200 text-gray-500 cursor-not-allowed' : 'bg-white hover:bg-gray-50 cursor-pointer' }}">
                            {{ $seat->row ?? '' }}{{ $seat->number ?? $seat->id }}
                        </div>
                    </label>
                @endforeach
            </div>

            @error('seat_ids')
                <p class="text-red-600 mt-4">{{ $message }}</p>
            @enderror

            <button class="mt-6 px-5 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
                Continue to Payment
            </button>
        </div>
    </form>
</div>
@endsection
