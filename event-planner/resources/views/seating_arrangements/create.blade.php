@extends('layouts.app')

@section('title', 'Add Seating Arrangement')

@section('content')
    <div style="background-color: #0f172a; min-height: 100vh; padding: 2rem; border-radius: 0.5rem; display: flex; justify-content: center; align-items: center;">
        <div style="background-color: #1e293b; padding: 2rem; border-radius: 0.75rem; width: 100%; max-width: 400px;">
            <h1 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 2rem; color: #fff; text-align: center;">Add Seating Arrangement for Event: {{ $event->name }}</h1>

            <form action="{{ route('seating_arrangements.store', $event) }}" method="POST">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label for="guest_id" style="display: block; color: #d1d5db; font-weight: 500; margin-bottom: 0.5rem;">Guest</label>
                    <select id="guest_id" name="guest_id" style="width: 100%; padding: 0.75rem; border: 1px solid #4b5563; border-radius: 0.375rem; background-color: #f8fafc; color: #374151; font-size: 1rem; transition: border-color 0.15s ease-in-out;" required>
                        @foreach($guests as $guest)
                            <option value="{{ $guest->id }}" style="background-color: #fff; color: #374151;">{{ $guest->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label for="seat_number" style="display: block; color: #d1d5db; font-weight: 500; margin-bottom: 0.5rem;">Seat Number</label>
                    <input type="text" id="seat_number" name="seat_number" style="width: 100%; padding: 0.75rem; border: 1px solid #4b5563; border-radius: 0.375rem; background-color: #f8fafc; color: #374151; font-size: 1rem; transition: border-color 0.15s ease-in-out;" required>
                </div>
                <button type="submit" style="background-color: #3b82f6; color: white; padding: 0.75rem 1.5rem; border-radius: 0.375rem; cursor: pointer; font-size: 1rem; font-weight: 600; transition: background-color 0.2s ease-in-out; width: 100%;">Save Seating Arrangement</button>
            </form>
        </div>
    </div>
@endsection

<!-- inline styles removed; use Tailwind utilities/components instead -->








{{-- @extends('layouts.app')

@section('title', 'Add Seating Arrangement')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Add Seating Arrangement for Event: {{ $event->name }}</h1>

    <form action="{{ route('seating_arrangements.store', $event) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="guest_id" class="block text-gray-700">Guest</label>
            <select id="guest_id" name="guest_id" class="w-full p-2 border border-gray-300 rounded" required>
                @foreach($guests as $guest)
                    <option value="{{ $guest->id }}">{{ $guest->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="seat_number" class="block text-gray-700">Seat Number</label>
            <input type="text" id="seat_number" name="seat_number" class="w-full p-2 border border-gray-300 rounded" required>
        </div>
        <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded">Save Seating Arrangement</button>
    </form>
@endsection --}}
