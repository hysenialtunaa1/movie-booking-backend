<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theatre;
use Illuminate\Http\Request;

class TheatreController extends Controller
{
    public function index()
    {
        $theatres = Theatre::latest()->paginate(10);
        return view('admin.theatres.index', compact('theatres'));
    }

    public function create()
    {
        return view('admin.theatres.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'city' => ['nullable','string','max:255'],
        ]);

        Theatre::create($data);

        return redirect()->route('admin.theatres.index')->with('success', 'Theatre created.');
    }

    public function edit(Theatre $theatre)
    {
        return view('admin.theatres.edit', compact('theatre'));
    }

    public function update(Request $request, Theatre $theatre)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'city' => ['nullable','string','max:255'],
        ]);

        $theatre->update($data);

        return redirect()->route('admin.theatres.index')->with('success', 'Theatre updated.');
    }

    public function destroy(Theatre $theatre)
    {
        $theatre->delete();
        return redirect()->route('admin.theatres.index')->with('success', 'Theatre deleted.');
    }
}
