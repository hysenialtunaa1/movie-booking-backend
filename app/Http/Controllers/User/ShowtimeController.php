<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\View\View;

class ShowtimeController extends Controller
{
   public function index(\App\Models\Movie $movie)
{
    $showtimes = $movie->showtimes()
        ->with('auditorium')
        ->orderBy('starts_at')
        ->get();

    return view('user.showtimes.index', compact('movie', 'showtimes'));
}

}
