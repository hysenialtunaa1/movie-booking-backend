@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Payment</h1>

    <div class="bg-white rounded-xl shadow p-6">
        <p class="mb-2"><b>Booking ID:</b> {{ $booking->id }}</p>
        <p class="mb-2"><b>Total:</b> € {{ number_format((float)$booking->total_amount, 2) }}</p>
        <p class="mb-6"><b>Status:</b> {{ $booking->status }}</p>

        <form method="POST" action="{{ route('payment.pay', $booking) }}">
            @csrf
            <button class="w-full px-5 py-3 rounded-lg bg-black text-white hover:bg-gray-900">
                Pay Now (Simulated)
            </button>
        </form>
    </div>
</div>
@endsection
