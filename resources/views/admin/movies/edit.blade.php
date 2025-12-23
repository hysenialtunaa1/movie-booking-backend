@extends('admin.layouts.app')

@section('title', 'Edit Movie')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-semibold">Edit Movie</h2>
            <p class="text-white/60 text-sm">Update movie details.</p>
        </div>

        <a href="{{ route('admin.movies.index') }}"
           class="rounded-xl bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-4 py-2">
            ← Back
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-red-500/10 ring-1 ring-red-400/20 p-4 text-red-100">
            <ul class="list-disc pl-5 space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.movies.update', $movie) }}"
          enctype="multipart/form-data"
          class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="text-sm text-white/70">Title</label>
            <input name="title" value="{{ old('title', $movie->title) }}"
                   class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none"
                   required>
        </div>

        <div>
            <label class="text-sm text-white/70">Description</label>
            <textarea name="description"
                      class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none"
                      rows="4">{{ old('description', $movie->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-white/70">Duration (minutes)</label>
                <input type="number" name="duration_minutes"
                       value="{{ old('duration_minutes', $movie->duration_minutes) }}"
                       class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none"
                       required>
            </div>

            <div>
                <label class="text-sm text-white/70">Rating (0-10)</label>
                <input type="number" step="0.1" name="rating"
                       value="{{ old('rating', $movie->rating) }}"
                       class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none">
            </div>

            <div>
                <label class="text-sm text-white/70">Release date</label>
                <input type="date" name="release_date"
                       value="{{ old('release_date', optional($movie->release_date)->format('Y-m-d')) }}"
                       class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none">
            </div>

            <div>
                <label class="text-sm text-white/70">Price (€)</label>
                <input type="number" step="0.01" name="price"
                       value="{{ old('price', $movie->price) }}"
                       class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none"
                       required>
            </div>
        </div>

        <div>
            <label class="text-sm text-white/70">Poster URL (optional)</label>
            <input type="url" name="poster_url"
                   value="{{ old('poster_url', $movie->poster_url) }}"
                   class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
            <div>
                <label class="text-sm text-white/70">Upload Poster (optional)</label>
                <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp"
                       class="mt-2 w-full rounded-xl bg-black/30 ring-1 ring-white/10 px-4 py-3 outline-none">
                <p class="text-xs text-white/50 mt-2">If you upload a new poster, the old one will be replaced.</p>
            </div>

            <div class="rounded-xl bg-black/20 ring-1 ring-white/10 p-4">
                <p class="text-sm text-white/70 mb-3">Current poster</p>
                @if($movie->poster_path)
                    <img src="{{ asset('storage/'.$movie->poster_path) }}" class="h-40 rounded-xl object-cover ring-1 ring-white/10" alt="">
                @elseif($movie->poster_url)
                    <img src="{{ $movie->poster_url }}" class="h-40 rounded-xl object-cover ring-1 ring-white/10" alt="">
                @else
                    <div class="h-40 rounded-xl bg-white/5 ring-1 ring-white/10 grid place-items-center text-white/50">
                        N/A
                    </div>
                @endif
            </div>
        </div>

        <div class="flex gap-3">
            <button class="rounded-xl bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30 ring-1 ring-emerald-400/25 px-5 py-3">
                Save changes
            </button>

            <a href="{{ route('admin.movies.index') }}"
               class="rounded-xl bg-white/5 hover:bg-white/10 ring-1 ring-white/10 px-5 py-3">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
