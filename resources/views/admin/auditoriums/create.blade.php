@extends('admin.layouts.app')

@section('title', 'Add Auditorium')

@section('content')
<div class="max-w-2xl">
    <h2 class="text-2xl font-semibold mb-1">Add Auditorium</h2>
    <p class="text-white/60 text-sm mb-6">Create a new auditorium.</p>

    @if ($errors->any())
        <div class="mb-6 rounded-xl bg-red-500/10 ring-1 ring-red-400/20 p-4 text-red-200">
            <ul class="list-disc pl-5 space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.auditoriums.store') }}"
          class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6 space-y-5">
        @csrf

        <div>
            <label class="text-sm text-white/70">Name</label>
            <input name="name" value="{{ old('name') }}"
                   class="mt-2 w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-400/30"
                   placeholder="e.g. Auditorium 1" required>
        </div>

        <div>
            <label class="text-sm text-white/70">Total Seats</label>
            <input type="number" name="total_seats" value="{{ old('total_seats', 0) }}" min="0"
                   class="mt-2 w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-400/30"
                   placeholder="e.g. 120" required>
        </div>

        <div class="flex items-center gap-3">
            <button class="rounded-xl bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30 ring-1 ring-emerald-400/25 px-5 py-2.5">
                Save
            </button>

            <a href="{{ route('admin.auditoriums.index') }}"
               class="rounded-xl bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-5 py-2.5 text-white/80">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

