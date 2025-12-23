@extends('admin.layouts.app')

@section('title', 'Add Movie')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold">Add Movie</h2>
        <p class="text-white/60 text-sm">Fill the details and save the movie.</p>
    </div>

    <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6">
       <form method="POST" action="{{ route('admin.movies.store') }}" enctype="multipart/form-data" class="space-y-5">

            @csrf

            <div>
                <label class="block text-sm text-white/80 mb-2">Title</label>
                <input name="title" value="{{ old('title') }}" required
                       class="w-full rounded-xl bg-black/30 border border-white/10 focus:border-emerald-400/40 focus:ring-emerald-400/20 px-4 py-3 outline-none"
                       placeholder="e.g. Interstellar" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                   <label class="block text-sm text-white/80 mb-2">Duration (minutes)</label>
<input type="number" name="duration_minutes" min="1" max="500" required
       value="{{ old('duration_minutes') }}"
       class="w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 outline-none"
       placeholder="e.g. 120">
@error('duration_minutes')
  <p class="text-red-300 text-xs mt-2">{{ $message }}</p>
@enderror


                </div>

                <div>
                    <label class="block text-sm text-white/80 mb-2">Rating</label>
                    <input name="rating" value="{{ old('rating') }}" required
                           class="w-full rounded-xl bg-black/30 border border-white/10 focus:border-emerald-400/40 focus:ring-emerald-400/20 px-4 py-3 outline-none"
                           placeholder="e.g. PG-13 / 8.6" />
                </div>

                <div>
                    <label class="block text-sm text-white/80 mb-2">Release Date</label>
                    <input type="date" name="release_date" value="{{ old('release_date') }}" required
                           class="w-full rounded-xl bg-black/30 border border-white/10 focus:border-emerald-400/40 focus:ring-emerald-400/20 px-4 py-3 outline-none" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-white/80 mb-2">Ticket Price (€)</label>
                    <input type="number" step="0.01" min="0" name="price" value="{{ old('price', '4.00') }}" required
                           class="w-full rounded-xl bg-black/30 border border-white/10 focus:border-emerald-400/40 focus:ring-emerald-400/20 px-4 py-3 outline-none"
                           placeholder="4.00" />
                    <p class="text-xs text-white/50 mt-2">This is the base ticket price for this movie.</p>
                </div>

               <div>
  <label class="block text-sm text-white/80 mb-2">Poster (Upload)</label>
  <input type="file" name="poster" accept="image/*"
       class="w-full rounded-xl bg-black/30 border border-white/10 px-4 py-3 outline-none">

  <p class="text-xs text-white/50 mt-2">PNG/JPG/WebP, max 2MB.</p>
</div>


            </div>

            <div class="flex items-center gap-3 pt-2">
                <button class="rounded-xl bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30 ring-1 ring-emerald-400/25 px-5 py-3">
                    Save Movie
                </button>

                <a href="{{ route('admin.movies.index') }}"
                   class="rounded-xl bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-5 py-3 text-white/80">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
