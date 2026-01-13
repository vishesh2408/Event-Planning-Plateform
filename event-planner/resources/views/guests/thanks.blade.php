@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Thanks, {{ $guest->name }}</h2>
    <p>Your response ({{ $rsvp->status }}) has been recorded. Thank you!</p>
</div>

@endsection
