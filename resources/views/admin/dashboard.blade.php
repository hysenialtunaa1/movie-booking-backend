@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-5">
        <div class="text-white/70 text-sm">Movies</div>
        <div class="text-3xl font-bold mt-2">{{ $stats['movies'] ?? 0 }}</div>
    </div>

    <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-5">
        <div class="text-white/70 text-sm">Theatres</div>
        <div class="text-3xl font-bold mt-2">{{ $stats['theatres'] ?? 0 }}</div>
    </div>

    <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-5">
        <div class="text-white/70 text-sm">Showtimes</div>
        <div class="text-3xl font-bold mt-2">{{ $stats['showtimes'] ?? 0 }}</div>
    </div>

    <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-5">
        <div class="text-white/70 text-sm">Bookings</div>
        <div class="text-3xl font-bold mt-2">{{ $stats['bookings'] ?? 0 }}</div>
    </div>

    <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-5">
        <div class="text-white/70 text-sm">Users</div>
        <div class="text-3xl font-bold mt-2">{{ $stats['users'] ?? 0 }}</div>
    </div>

    <div class="rounded-xl bg-white/5 ring-1 ring-white/10 p-5">
        <div class="text-white/70 text-sm">Admins</div>
        <div class="text-3xl font-bold mt-2">{{ $stats['admins'] ?? 0 }}</div>
    </div>
</div>
@endsection
