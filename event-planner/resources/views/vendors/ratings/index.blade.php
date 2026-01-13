@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ratings for {{ $vendor->name }}</h1>

    <p>Average rating: <strong>{{ number_format($vendor->averageRating(), 2) }}</strong></p>

    <form action="{{ route('vendors.ratings.store', $vendor->id) }}" method="POST" class="mb-6">
        @csrf
        <label for="rating">Your rating (1-5)</label>
        <select name="rating" id="rating" required>
            <option value="">Choose...</option>
            @for($i=1;$i<=5;$i++)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select>

        <div class="mt-2">
            <label for="notes">Notes (optional)</label><br>
            <textarea name="notes" id="notes" rows="3" class="w-full"></textarea>
        </div>

        <button type="submit" class="mt-2 btn btn-primary">Submit Rating</button>
    </form>

    <h2>All ratings</h2>
    @if($ratings->count())
        <ul>
            @foreach($ratings as $r)
                <li>
                    <strong>{{ $r->rating }}/5</strong> by {{ $r->user?->name ?? 'Guest' }} — {{ $r->created_at->diffForHumans() }}
                    @if($r->notes)
                        <div class="ml-4">{{ $r->notes }}</div>
                    @endif
                </li>
            @endforeach
        </ul>

        {{ $ratings->links() }}
    @else
        <p>No ratings yet.</p>
    @endif
</div>
@endsection
