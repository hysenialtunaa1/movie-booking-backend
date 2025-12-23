<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function index(): View
    {
        $movies = Movie::latest()->paginate(10);
        return view('admin.movies.index', compact('movies'));
    }

    public function create(): View
    {
        return view('admin.movies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'duration_minutes' => ['required','integer','min:1','max:500'],
            'release_date' => ['nullable','date'],
            'rating' => ['nullable','numeric','min:0','max:10'],
            'price' => ['required','numeric','min:0'],
            'poster_url' => ['nullable','url','max:255'],
            'poster' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        Movie::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'],
            'release_date' => $data['release_date'] ?? null,
            'rating' => $data['rating'] ?? null,
            'price' => $data['price'],
            'poster_url' => $data['poster_url'] ?? null,
            'poster_path' => $posterPath,
        ]);

        return redirect()->route('admin.movies.index')->with('success', 'Movie created successfully.');
    }

    public function edit(Movie $movie): View
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'duration_minutes' => ['required','integer','min:1','max:500'],
            'release_date' => ['nullable','date'],
            'rating' => ['nullable','numeric','min:0','max:10'],
            'price' => ['required','numeric','min:0'],
            'poster_url' => ['nullable','url','max:255'],
            'poster' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('poster')) {
            if ($movie->poster_path) {
                Storage::disk('public')->delete($movie->poster_path);
            }
            $movie->poster_path = $request->file('poster')->store('posters', 'public');
        }

        $movie->fill([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'],
            'release_date' => $data['release_date'] ?? null,
            'rating' => $data['rating'] ?? null,
            'price' => $data['price'],
            'poster_url' => $data['poster_url'] ?? null,
        ])->save();

        return redirect()->route('admin.movies.index')->with('success', 'Movie updated successfully.');
    }

    public function destroy(Movie $movie): RedirectResponse
    {
        if ($movie->poster_path) {
            Storage::disk('public')->delete($movie->poster_path);
        }
        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'Movie deleted successfully.');
    }
}
