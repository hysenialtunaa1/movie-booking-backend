<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\View\View;

class MovieBrowseController extends Controller
{
    public function index(): View
    {
        $movies = Movie::latest()->paginate(12);
        return view('user.movies.index', compact('movies'));
    }

    public function show(Movie $movie): View
    {
        return view('user.movies.show', compact('movie'));
    }
}
