@extends('admin.layouts.app', ['title' => 'Add Theatre'])

@section('content')
<form method="POST" action="{{ route('admin.theatres.store') }}" class="max-w-xl bg-white border rounded-xl p-6">
    @csrf
    <div class="mb-4">
        <label class="block text-sm mb-1">Name</label>
        <input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required>
        @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm mb-1">City</label>
        <input name="city" value="{{ old('city') }}" class="w-full border rounded px-3 py-2">
        @error('city') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
    </div>

    <button class="px-4 py-2 bg-green-600 text-white rounded">Save</button>
</form>
@endsection
