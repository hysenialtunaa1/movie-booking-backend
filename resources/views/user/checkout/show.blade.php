@extends('layouts.app')

@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-bold">Checkout</h1>
  <p class="text-white/60 mt-1">Review your booking</p>
</div>

<div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6">
  <div class="text-lg font-semibold">{{ $booking->showtime->movie->title }}</div>
  <div class="text-white/60 text-sm mt-1">
    {{ \Illuminate\Support\Carbon::parse($booking->showtime->starts_at)->format('Y-m-d H:i') }}
  </div>

  <div class="mt-4 text-white/80">
    Seats:
    <span class="text-emerald-200 font-semibold">
      {{ $booking->seats->map(fn($s)=>$s->row.$s->number)->join(', ') }}
    </span>
  </div>

  <div class="mt-4 text-white/80">
   <p class="text-lg">
    <span class="text-white/60">Total:</span>
    <span class="text-emerald-300 font-bold">
        € {{ number_format((float) $booking->total_price, 2) }}
    </span>
</p>

  </div>

  <a href="{{ route('payment.show', $booking) }}"
   class="mt-6 inline-flex rounded-xl bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30 ring-1 ring-emerald-400/25 px-5 py-2.5">
  Go to payment →
</a>

</div>
@endsection
