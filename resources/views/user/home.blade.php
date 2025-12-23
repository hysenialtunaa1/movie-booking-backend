@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <h1 class="text-2xl font-semibold mb-6">Now Showing</h1>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    @foreach($movies as $movie)
      <div class="rounded-2xl bg-white shadow overflow-hidden">
        <div class="h-56 bg-gray-100">
          @if($movie->poster_path)
            <img src="{{ asset('storage/'.$movie->poster_path) }}" class="w-full h-full object-cover" alt="">
          @elseif($movie->poster_url)
            <img src="{{ $movie->poster_url }}" class="w-full h-full object-cover" alt="">
          @endif
        </div>

        <div class="p-4">
          <div class="font-semibold">{{ $movie->title }}</div>
          <div class="text-sm text-gray-600">{{ $movie->duration_minutes }} min · €{{ number_format((float)$movie->price,2) }}</div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
