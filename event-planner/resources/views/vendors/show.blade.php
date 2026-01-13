@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $vendor->name }}</h2>
    <p><strong>Service:</strong> {{ $vendor->service_type }}</p>
    <p><strong>Phone:</strong> {{ $vendor->phone }}</p>
    <p><strong>Email:</strong> {{ $vendor->email }}</p>
    <p><strong>Cost:</strong> ₹{{ number_format($vendor->cost ?? 0, 2) }}</p>

    <div class="mt-3">
        <a href="{{ route('vendors.ratings.index', $vendor) }}" class="btn btn-primary">See Ratings</a>
    </div>

    <h3 class="mt-5">Average rating: {{ number_format($average, 2) }}</h3>

    <h4 class="mt-4">Recent reviews</h4>
    <ul>
        @forelse($vendor->ratings as $rating)
            <li><strong>{{ $rating->user?->name ?? 'Anonymous' }}:</strong> {{ $rating->rating }} / 5 — {{ $rating->notes }}</li>
        @empty
            <li>No reviews yet.</li>
        @endforelse
    </ul>
</div>
@endsection
