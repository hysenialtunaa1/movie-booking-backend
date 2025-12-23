@extends('admin.layouts.app', ['title' => 'Theatres'])

@section('content')
<div class="flex items-center justify-between mb-4">
    <div class="text-gray-600">Manage theatres</div>
    <a class="px-4 py-2 bg-green-600 text-white rounded" href="{{ route('admin.theatres.create') }}">Add Theatre</a>
</div>

<div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left p-3">Name</th>
                <th class="text-left p-3">City</th>
                <th class="text-right p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($theatres as $t)
            <tr class="border-t">
                <td class="p-3">{{ $t->name }}</td>
                <td class="p-3">{{ $t->city ?? '-' }}</td>
                <td class="p-3 text-right">
                    <a class="underline" href="{{ route('admin.theatres.edit', $t) }}">Edit</a>
                </td>
            </tr>
        @empty
            <tr><td class="p-5 text-center text-gray-500" colspan="3">No theatres yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
