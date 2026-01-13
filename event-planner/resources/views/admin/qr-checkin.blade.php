{{-- @extends('layouts.app')

@section('title', 'QR Check-in')

@section('content')
<div class="container mx-auto">
    <h2 class="text-2xl font-semibold mb-4">QR Code for Check-in</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($guests as $guest)
        <div class="bg-white shadow-lg p-6 rounded-lg">
            <h3 class="text-lg font-medium">{{ $guest->name }}</h3>
            <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($guest->id, 'QR_CODE') }}" alt="QR Code for {{ $guest->name }}">
            <p class="mt-2 text-sm">Guest ID: {{ $guest->id }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection --}}


@extends('layouts.app')

@section('title', 'QR Check-in')

@section('content')
<div class="container">
    <h2 class="qr-title">QR Code for Check-in</h2>

    <div class="guest-grid">
        @foreach($guests as $guest)
        <div class="guest-card guest-card-{{ $loop->index % 4 + 1 }}">
            <h3 class="guest-name">{{ $guest->name }}</h3>
            <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($guest->id, 'QR_CODE') }}" alt="QR Code for {{ $guest->name }}" class="qr-code">
            <p class="guest-id">Guest ID: {{ $guest->id }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection

<!-- inline styles removed from admin QR checkin view; use Tailwind utilities instead -->

