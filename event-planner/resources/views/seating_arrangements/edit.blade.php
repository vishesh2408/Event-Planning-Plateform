@extends('layouts.app')

@section('title', 'Edit Seating Arrangement')

@section('content')
    <div class="container mx-auto mt-8">
        <h1 class="text-2xl font-semibold mb-4 text-center text-white">Edit Seating Arrangement</h1>

        <div class="card">
            <form action="{{ route('seating_arrangements.update', $seatingArrangement) }}" method="POST" class="form-container">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="guest_id" class="label">Guest</label>
                    <select id="guest_id" name="guest_id" class="input-select">
                        @foreach($guests as $guest)
                            <option value="{{ $guest->id }}" {{ $seatingArrangement->guest_id == $guest->id ? 'selected' : '' }}>
                                {{ $guest->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="seat_number" class="label">Seat Number</label>
                    <input type="text" id="seat_number" name="seat_number" class="input-text" value="{{ $seatingArrangement->seat_number }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Update Seating Arrangement</button>
            </form>
        </div>
    </div>

    <!-- inline styles removed; use Tailwind utilities instead -->
@endsection















{{-- @extends('layouts.app')

@section('title', 'Edit Seating Arrangement')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Edit Seating Arrangement for Event: {{ $seatingArrangement->event->name }}</h1>

    <form action="{{ route('seating_arrangements.update', $seatingArrangement) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="guest_id" class="block text-gray-700">Guest</label>
            <select id="guest_id" name="guest_id" class="w-full p-2 border border-gray-300 rounded" required>
                @foreach($guests as $guest)
                    <option value="{{ $guest->id }}" {{ $seatingArrangement->guest_id == $guest->id ? 'selected' : '' }}>
                        {{ $guest->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="seat_number" class="block text-gray-700">Seat Number</label>
            <input type="text" id="seat_number" name="seat_number" class="w-full p-2 border border-gray-300 rounded" value="{{ $seatingArrangement->seat_number }}" required>
        </div>
        <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded">Update Seating Arrangement</button>
    </form>
@endsection --}}
