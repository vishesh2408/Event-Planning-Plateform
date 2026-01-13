@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="text-xl font-semibold">Send Message</h2>
        @if(isset($event))
            <p class="text-sm text-gray-500">Currently composing for: <strong>{{ $event->title }}</strong></p>
        @endif
    </div>

    @if(!empty($events) && $events->count() > 1)
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Select Event</label>
            <select id="event_select" name="event_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                @foreach($events as $e)
                    <option value="{{ $e->id }}" {{ isset($event) && $event->id == $e->id ? 'selected' : '' }}>{{ $e->title }} — {{ optional($e->event_date)->format('Y-m-d') }}</option>
                @endforeach
            </select>
        </div>
    @else
        {{-- ensure the form still includes the event id when there is only one or when fallback used --}}
        @if(isset($event))
            <input type="hidden" name="event_id" value="{{ $event->id }}">
        @endif
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('communications.store') }}">
        @csrf

        <div class="form-group">
            <label>Recipient Type</label>
            <select name="recipient_type" class="form-control" required>
                <option value="guest">Guest</option>
                <option value="vendor">Vendor</option>
            </select>
        </div>

        <div class="form-group">
            <label>Recipient</label>
            <select name="recipient_id" class="form-control" required>
                <optgroup label="Guests">
                @foreach($guests as $g)
                    <option value="{{ $g->id }}">{{ $g->name }} &lt;{{ $g->email }}&gt;</option>
                @endforeach
                </optgroup>
                <optgroup label="Vendors">
                @foreach($vendors as $v)
                    <option value="{{ $v->id }}">{{ $v->name }}</option>
                @endforeach
                </optgroup>
            </select>
        </div>

        <div class="form-group">
            <label>Subject</label>
            <input name="subject" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="6" required></textarea>
        </div>

        <button class="btn btn-primary mt-2">Send</button>
    </form>
</div>
@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Communication</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- inline styles removed; use Tailwind utilities instead -->
</head>
<body>
    <div class="container">
        <h2>Send Message for Event: {{ $event->name }}</h2>
        <form action="{{ route('communications.store', $event) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Send To:</label><br>
                <label><input type="radio" name="recipient_type" value="guest" checked> Guest</label>
                <label><input type="radio" name="recipient_type" value="vendor"> Vendor</label>
            </div>

            <div class="mb-4">
                <label for="recipient_id">Recipient</label>
                <select name="recipient_id" required>
                    <optgroup label="Guests">
                        @foreach($guests as $guest)
                            <option value="{{ $guest->id }}">{{ $guest->name }} ({{ $guest->email }})</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Vendors">
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->name }} ({{ $vendor->email }})</option>
                        @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="subject">Subject</label>
                <input type="text" name="subject" required>
            </div>

            <div class="mb-4">
                <label for="message">Message</label>
                <textarea name="message" rows="5" required></textarea>
            </div>

            <button type="submit">Send</button>
        </form>
    </div>
</body>
</html>
















{{-- @extends('layouts.app')

@section('title', 'Send Communication')

@section('content')
<h2 class="text-xl font-semibold mb-4">Send Message for Event: {{ $event->name }}</h2>

<form action="{{ route('communications.store', $event) }}" method="POST">
    @csrf
    <div class="mb-4">
        <label>Send To:</label><br>
        <label><input type="radio" name="recipient_type" value="guest" checked> Guest</label>
        <label><input type="radio" name="recipient_type" value="vendor"> Vendor</label>
    </div>

    <div class="mb-4">
        <label for="recipient_id">Recipient</label>
        <select name="recipient_id" class="w-full border p-2" required>
            <optgroup label="Guests">
                @foreach($guests as $guest)
                    <option value="{{ $guest->id }}">{{ $guest->name }} ({{ $guest->email }})</option>
                @endforeach
            </optgroup>
            <optgroup label="Vendors">
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}">{{ $vendor->name }} ({{ $vendor->email }})</option>
                @endforeach
            </optgroup>
        </select>
    </div>

    <div class="mb-4">
        <label for="subject">Subject</label>
        <input type="text" name="subject" class="w-full border p-2" required>
    </div>

    <div class="mb-4">
        <label for="message">Message</label>
        <textarea name="message" class="w-full border p-2" rows="5" required></textarea>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Send</button>
</form>
@endsection --}}
