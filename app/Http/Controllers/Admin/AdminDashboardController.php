<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Theatre;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'movies' => class_exists(Movie::class) ? Movie::count() : 0,
                'theatres' => class_exists(Theatre::class) ? Theatre::count() : 0,
                'showtimes' => class_exists(Showtime::class) ? Showtime::count() : 0,
                'bookings' => class_exists(Booking::class) ? Booking::count() : 0,
                'users' => User::where('role', 'user')->count(),
                'admins' => User::where('role', 'admin')->count(),
            ],
        ]);
    }
}
