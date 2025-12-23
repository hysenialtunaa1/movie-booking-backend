@extends('layouts.app')

@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-bold">Payment</h1>
  <p class="text-white/60 mt-1">Demo payment (marks booking as paid)</p>
</div>

<div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6 max-w-lg">

  <div class="text-white/80">
    Movie:
    <span class="font-semibold">
      {{ $booking->showtime->movie->title }}
    </span>
  </div>

  <div class="mt-2 text-white/80">
    Showtime:
    {{ $booking->showtime->starts_at->format('Y-m-d H:i') }}
  </div>

  <div class="mt-2 text-white/80">
    Seats:
    <span class="text-white/90">
      {{ $booking->seats->map(fn($s) => $s->row.$s->number)->join(', ') }}
    </span>
  </div>

  <div class="mt-4 text-lg">
    Total:
    <span class="text-emerald-300 font-bold">
      € {{ number_format((float)$booking->total_price, 2) }}
    </span>
  </div>

  {{-- PAYMENT FORM --}}
  <form method="POST" action="{{ route('payment.pay', $booking) }}" class="mt-6">
    @csrf

    <button
      type="submit"
      class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-500 px-6 py-3 font-semibold text-black transition"
    >
      Pay now →
    </button>
  </form>

</div>
@endsection
