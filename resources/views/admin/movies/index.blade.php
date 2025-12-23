@extends('admin.layouts.app')

@section('title', 'Movies')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold">Movies</h2>
        <p class="text-white/60 text-sm">Manage all movies (add/edit/delete).</p>
    </div>

    <a href="{{ route('admin.movies.create') }}"
       class="inline-flex items-center gap-2 rounded-xl bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30 ring-1 ring-emerald-400/25 px-4 py-2.5">
        <span class="text-lg">＋</span> Add Movie
    </a>
</div>

<div class="rounded-2xl bg-white/5 ring-1 ring-white/10 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-white/70">
            <tr>
                <th class="text-left font-semibold px-6 py-4">Poster</th>
                <th class="text-left font-semibold px-6 py-4">Title</th>
                <th class="text-left font-semibold px-6 py-4">Duration</th>
                <th class="text-left font-semibold px-6 py-4">Rating</th>
                <th class="text-left font-semibold px-6 py-4">Release</th>
                <th class="text-left font-semibold px-6 py-4">Price</th>
                <th class="text-right font-semibold px-6 py-4">Actions</th>


            </tr>
            </thead>

            <tbody class="divide-y divide-white/10">
            @forelse($movies as $movie)
                <tr class="hover:bg-white/5">

                    {{-- Poster --}}
                    <td class="px-6 py-4">
                        @if($movie->poster_path)
                            <img
                                src="{{ asset('storage/'.$movie->poster_path) }}"
                                alt="poster"
                                class="h-16 w-12 rounded-lg object-cover ring-1 ring-white/10"
                            >
                        @else
                            <div
                                class="h-16 w-12 rounded-lg bg-white/5 ring-1 ring-white/10 grid place-items-center text-xs text-white/50">
                                N/A
                            </div>
                        @endif
                    </td>

                    <!-- <td class="px-6 py-4">
  @if($movie->poster_path)
    <img src="{{ asset('storage/'.$movie->poster_path) }}"
         class="h-14 w-10 rounded-lg object-cover ring-1 ring-white/10" alt="poster">
  @elseif($movie->poster_url)
    <img src="{{ $movie->poster_url }}"
         class="h-14 w-10 rounded-lg object-cover ring-1 ring-white/10" alt="poster">
  @else
    <div class="h-14 w-10 rounded-lg bg-white/5 ring-1 ring-white/10 grid place-items-center text-xs text-white/50">
      N/A
    </div>
  @endif
</td> -->


                    {{-- Title --}}
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $movie->title }}</div>
                        <div class="text-white/50 text-xs">ID: {{ $movie->id }}</div>
                    </td>

                    {{-- Duration --}}
                    <td class="px-6 py-4 text-white/80">
                        {{ $movie->duration_minutes }} min
                    </td>

                    {{-- Rating --}}
                    <td class="px-6 py-4 text-white/80">
                        {{ $movie->rating ?? '—' }}
                    </td>

                    {{-- Release --}}
                    <td class="px-6 py-4 text-white/80">
                        {{ optional($movie->release_date)->format('Y-m-d') ?? '—' }}
                    </td>

                    {{-- Price --}}
                    <td class="px-6 py-4 text-white/80">
                        € {{ number_format((float)$movie->price, 2) }}
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.movies.edit', $movie) }}"
                               class="rounded-lg bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-3 py-1.5">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.movies.destroy', $movie) }}"
                                  onsubmit="return confirm('Delete this movie?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="rounded-lg bg-red-500/10 hover:bg-red-500/20 ring-1 ring-red-400/15 px-3 py-1.5 text-red-200">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-white/60">
                        No movies yet. Click
                        <span class="text-emerald-200 font-semibold">“Add Movie”</span>.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
