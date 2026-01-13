@extends('layouts.app')

@php
    use Illuminate\Support\Carbon;
@endphp

@section('title', 'Event Calendar')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8 flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 p-6 text-white shadow-lg">
        <div>
            <p class="text-sm uppercase tracking-wide text-white/80">Schedule Overview</p>
            <h1 class="text-3xl font-semibold">Upcoming & In-Progress Events</h1>
        </div>
        <p class="max-w-3xl text-sm text-white/90">
            Every live event and planning milestone shows up here. Use it to keep track of overlaps, spot empty weeks, and
            make sure stakeholders know what is coming next.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        @forelse($calendarEvents as $entry)
            @php
                $start = !empty($entry['start']) ? Carbon::parse($entry['start']) : null;
                $end = !empty($entry['end']) ? Carbon::parse($entry['end']) : null;
            @endphp
            <article class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40 transition hover:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-400">
                            {{ $start ? $start->format('M') : 'TBD' }}
                        </p>
                        <p class="text-3xl font-semibold text-white">
                            {{ $start ? $start->format('d') : '–' }}
                        </p>
                    </div>
                    <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-medium text-emerald-400">
                        {{ $start ? $start->format('l') : 'Date pending' }}
                    </span>
                </div>
                <h2 class="mt-4 text-xl font-semibold text-white">{{ $entry['title'] ?? 'Untitled Event' }}</h2>
                @if($start || $end)
                    <p class="mt-1 text-sm text-gray-400">
                        {{ $start ? $start->format('M d, Y g:i A') : 'Start time TBD' }}
                        @if($end)
                            &middot; wraps {{ $end->format('M d, Y g:i A') }}
                        @endif
                    </p>
                @else
                    <p class="mt-1 text-sm text-gray-400">Schedule pending</p>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-700 bg-gray-900/70 p-10 text-center shadow-xl shadow-gray-900/40">
                <p class="text-lg font-semibold text-white">No events on the calendar</p>
                <p class="mt-2 text-sm text-gray-400">Start planning your first event to populate this view.</p>
                <a href="{{ route('events.create') }}" class="mt-4 inline-flex items-center rounded-full bg-indigo-600 px-5 py-2 text-sm font-medium text-white shadow hover:bg-indigo-500">Create event</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
