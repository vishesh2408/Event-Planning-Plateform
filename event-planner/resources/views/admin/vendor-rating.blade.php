{{-- @extends('layouts.app')

@section('title', 'Vendor Rating')

@section('content')
<div class="container mx-auto">
    <h2 class="text-2xl font-semibold mb-4">Rate Vendor</h2>

    <form action="{{ route('admin.rateVendor') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700">Vendor</label>
            <select name="vendor_id" class="w-full border px-4 py-2 rounded">
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Rating</label>
            <input type="number" name="rating" max="5" min="1" class="w-full border px-4 py-2 rounded" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit Rating</button>
    </form>
</div>
@endsection --}}











@extends('layouts.app')

@section('title', 'Vendor Rating')

@section('content')
<div class="container text-white">
    <h2 class="text-2xl font-semibold mb-4 text-blue-400">Rate Vendor</h2>

    <form action="{{ route('admin.rateVendor') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-300">Vendor</label>
            <select name="vendor_id" class="w-full border px-4 py-2 rounded bg-white text-gray-900">
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-300">Rating</label>
            <input type="number" name="rating" max="5" min="1" class="w-full border px-4 py-2 rounded bg-white text-gray-900" required>
        </div>

        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Submit Rating</button>
    </form>
</div>
@endsection

<!-- Inline styles removed; use Tailwind utilities and centralized CSS -->
