<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Booking $booking): View
    {
        abort_unless($booking->user_id === Auth::id(), 403);
        return view('user.payment.show', compact('booking'));
    }

    public function pay(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        // demo payment: shëno si paid
        $booking->update(['status' => 'paid']);

        return redirect()->route('dashboard')->with('success', 'Payment completed!');
    }
}
