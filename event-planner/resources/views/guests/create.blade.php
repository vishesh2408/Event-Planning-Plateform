@extends('layouts.app')

@section('title', 'Add Guest')

@section('header')
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Management</p>
        <h1 class="text-3xl font-semibold text-white">Add New Guest</h1>
        <p class="text-sm text-gray-400">Invite a guest to one of your events.</p>
    </div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    @if(session('error'))
        <div class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-400">
            {{ session('error') }}
        </div>
    @endif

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

    @if($events->isEmpty())
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 p-12 text-center shadow-xl shadow-gray-900/40">
            <div class="mx-auto max-w-md space-y-3">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-800">
                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white">No Events Available</h3>
                <p class="text-sm text-gray-400">You need to create an event before adding guests.</p>
                <a href="{{ route('events.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-400">
                    Create Event
                </a>
            </div>
        </section>
    @else
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
            <form method="POST" action="{{ route('guests.store') }}">
                @csrf

                <div class="mb-5">
                    <label for="event_id" class="block text-sm font-medium text-gray-300">Event <span class="text-red-400">*</span></label>
                    <select name="event_id" id="event_id" required class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                        <option value="">Select an event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->title ?? $event->name ?? 'Event #' . $event->id }}
                                @if($event->event_date)
                                    - {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('event_id')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="name" class="block text-sm font-medium text-gray-300">Guest Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autocomplete="name" class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" placeholder="John Doe">
                    @error('name')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-300">Email Address <span class="text-red-400">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1 block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" placeholder="john@example.com">
                    @error('email')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">A unique invitation token will be generated automatically.</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Guest
                    </button>
                    <a href="{{ route('guests.index') }}" class="text-sm text-gray-400 hover:text-gray-300">Cancel</a>
                </div>
            </form>
        </section>
    @endif
</div>
@endsection
