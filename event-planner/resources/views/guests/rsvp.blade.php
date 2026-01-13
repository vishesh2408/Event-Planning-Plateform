@extends('layouts.app')

@section('content')
<div class="container">
    <h2>RSVP — {{ $event->title }}</h2>

    <p>Hello {{ $guest->name }}, please confirm your attendance for the event.</p>

    <form action="{{ route('rsvp.submit', $guest->token) }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="inline-flex items-center">
                <input type="radio" name="status" value="confirmed" class="mr-2"> Accept
            </label>
            <label class="inline-flex items-center ml-3">
                <input type="radio" name="status" value="declined" class="mr-2"> Decline
            </label>
        </div>

        <button class="btn btn-primary" type="submit">Submit</button>
    </form>
</div>

@endsection
