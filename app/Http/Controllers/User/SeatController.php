<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeatController extends Controller
{
    public function index(Showtime $showtime)
    {
        $seats = Seat::where('auditorium_id', $showtime->auditorium_id)
            ->orderBy('id')
            ->get();

        $reservedSeatIds = \DB::table('booking_seat')
            ->join('bookings', 'bookings.id', '=', 'booking_seat.booking_id')
            ->where('bookings.showtime_id', $showtime->id)
            ->pluck('booking_seat.seat_id')
            ->toArray();

        return view('user.seats.index', compact('showtime', 'seats', 'reservedSeatIds'));
    }

    public function reserve(Request $request, Showtime $showtime)
    {
        $data = $request->validate([
            'seat_ids' => ['required', 'array', 'min:1'],
            'seat_ids.*' => ['integer', 'exists:seats,id'],
        ]);

        // Kontrollo që ulëset i takojnë këtij auditorium-i
        $count = Seat::where('auditorium_id', $showtime->auditorium_id)
            ->whereIn('id', $data['seat_ids'])
            ->count();

        if ($count !== count($data['seat_ids'])) {
            return back()->withErrors(['seat_ids' => 'Invalid seats selected.'])->withInput();
        }

        // Mos lejo ulëse që janë rezervuar më herët për këtë showtime
        $alreadyTaken = \DB::table('booking_seat')
            ->join('bookings', 'bookings.id', '=', 'booking_seat.booking_id')
            ->where('bookings.showtime_id', $showtime->id)
            ->whereIn('booking_seat.seat_id', $data['seat_ids'])
            ->exists();

        if ($alreadyTaken) {
            return back()->withErrors(['seat_ids' => 'Some seats are already reserved. Please choose others.']);
        }

        // Krijo booking
        $qty = count($data['seat_ids']);
        $total = $qty * (float) $showtime->price;

    $booking = Booking::create([
    'booking_code' => 'BK-' . strtoupper(\Illuminate\Support\Str::random(8)),
    'user_id' => Auth::id(),
    'showtime_id' => $showtime->id,
    'tickets_count'  => $qty,
    'total_price' => $total,
    'status' => 'pending',
]);



        $booking->seats()->attach($data['seat_ids']);

        return redirect()->route('checkout.show', $booking);
//  s

    }
}
