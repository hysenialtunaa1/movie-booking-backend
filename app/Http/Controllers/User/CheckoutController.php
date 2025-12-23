<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        $booking->load([
            'showtime.movie',
            'showtime.auditorium',
            'seats'
        ]);

        return view('user.checkout.show', [
            'booking' => $booking,
        ]);
    }
}
