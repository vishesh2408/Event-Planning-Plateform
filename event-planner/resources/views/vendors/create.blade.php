@extends('layouts.app')

@section('title', 'Add Vendor')

@section('header')
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Management</p>
        <h1 class="text-3xl font-semibold text-white">Add New Vendor</h1>
        <p class="text-sm text-gray-400">Register a new service provider for your events.</p>
    </div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4">
            <p class="mb-2 text-sm font-semibold text-red-400">Please fix the following errors:</p>
            <ul class="list-disc space-y-1 pl-5 text-sm text-red-400">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
        <form action="{{ route('vendors.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-300">Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $vendor->name ?? '') }}" required autocomplete="name" class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" placeholder="ABC Catering Services">
                @error('name')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="service_type" class="block text-sm font-medium text-gray-300">Service Type <span class="text-red-400">*</span></label>
                <input type="text" name="service_type" id="service_type" value="{{ old('service_type', $vendor->service_type ?? '') }}" required autocomplete="off" class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" placeholder="Catering, Photography, DJ, etc.">
                @error('service_type')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="phone" class="block text-sm font-medium text-gray-300">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $vendor->phone ?? '') }}" autocomplete="tel" class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" placeholder="+91 98765 43210">
                @error('phone')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="cost" class="block text-sm font-medium text-gray-300">Cost (₹)</label>
                <input type="number" step="0.01" name="cost" id="cost" value="{{ old('cost', $vendor->cost ?? '') }}" autocomplete="off" class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" placeholder="50000.00">
                @error('cost')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-300">Notes</label>
                <textarea name="notes" id="notes" rows="4" autocomplete="off" class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" placeholder="Additional details about the vendor...">{{ old('notes', $vendor->notes ?? '') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Vendor
                </button>
                <a href="{{ route('vendors.index') }}" class="text-sm text-gray-400 hover:text-gray-300">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection

