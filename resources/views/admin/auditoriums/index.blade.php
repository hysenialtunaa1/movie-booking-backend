@extends('admin.layouts.app')

@section('title', 'Auditoriums')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold">Auditoriums</h2>
        <p class="text-white/60 text-sm">Manage auditoriums (add/edit/delete).</p>
    </div>

    <a href="{{ route('admin.auditoriums.create') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30 ring-1 ring-emerald-400/25 px-4 py-2.5">
        <span class="text-lg">＋</span> Add Auditorium
    </a>
</div>

<div class="rounded-2xl bg-white/5 ring-1 ring-white/10 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-white/70">
            <tr>
                <th class="text-left font-semibold px-6 py-4">Name</th>
                <th class="text-left font-semibold px-6 py-4">Total Seats</th>
                <th class="text-right font-semibold px-6 py-4">Actions</th>
            </tr>
            </thead>

            <tbody class="divide-y divide-white/10">
            @forelse($auditoriums as $aud)
                <tr class="hover:bg-white/5">
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $aud->name }}</div>
                        <div class="text-white/50 text-xs">ID: {{ $aud->id }}</div>
                    </td>
                    <td class="px-6 py-4 text-white/80">{{ $aud->total_seats }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.auditoriums.edit', $aud) }}"
                               class="rounded-lg bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-3 py-1.5">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('admin.auditoriums.destroy', $aud) }}"
                                  onsubmit="return confirm('Delete this auditorium?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg bg-red-500/10 hover:bg-red-500/20 ring-1 ring-red-400/15 px-3 py-1.5 text-red-200">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-white/60">
                        No auditoriums yet. Click <span class="text-emerald-200 font-semibold">“Add Auditorium”</span>.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
