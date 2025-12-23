<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auditorium; // 👈 KJO ËSHTË KRITIKE
use Illuminate\Http\Request;

class AuditoriumController extends Controller
{
    public function index()
    {
        $auditoriums = Auditorium::latest()->get();
        return view('admin.auditoriums.index', compact('auditoriums'));
    }

    public function create()
    {
        return view('admin.auditoriums.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'total_seats' => ['required','integer','min:1'],
        ]);

        $aud = \App\Models\Auditorium::create($data);

// shembull: gjenero rreshta A-J, 10 ulëse për rresht (100 total)
$rows = range('A', 'J');
$perRow = 10;

foreach ($rows as $row) {
    for ($n=1; $n <= $perRow; $n++) {
        \App\Models\Seat::create([
            'auditorium_id' => $aud->id,
            'row' => $row,
            'number' => $n,
        ]);
    }
}


        Auditorium::create($data);

        return redirect()
            ->route('admin.auditoriums.index')
            ->with('success', 'Auditorium created.');
    }
}
