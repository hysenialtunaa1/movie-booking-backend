@extends('admin.layouts.app', ['title' => 'Edit Theatre'])

@section('content')
<form method="POST" action="{{ route('admin.theatres.update', $theatre) }}" class="max-w-xl bg-white border rounded-xl p-6">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm mb-1">Name</label>
        <input name="name" value="{{ old('name', $theatre->name) }}" class="w-full border rounded px-3 py-2" required>
        @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm mb-1">City</label>
        <input name="city" value="{{ old('city', $theatre->city) }}" class="w-full border rounded px-3 py-2">
        @error('city') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>

    <button class="px-4 py-2 bg-gray-900 text-white rounded">Update</button>
</form>
@endsection
