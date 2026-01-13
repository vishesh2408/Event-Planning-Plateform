@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Import Guests for: {{ $event->title }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('events.guests.import', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="csv">CSV file (header: name,email)</label>
            <input type="file" name="csv" id="csv" class="form-control">
            @error('csv') <div class="error-box">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary" type="submit">Upload</button>
    </form>
    <p class="mt-3">Sample CSV content:<br><code>name,email
John Doe,john@example.com
Jane Roe,jane@example.com</code></p>
</div>

@endsection
