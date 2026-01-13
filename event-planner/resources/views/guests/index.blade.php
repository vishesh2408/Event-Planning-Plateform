@extends('layouts.app')

@section('title', 'Guests')

@section('header')
    <div class="space-y-1 px-4 sm:px-0">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Management</p>
        <h1 class="text-2xl sm:text-3xl font-semibold text-white">All Guests</h1>
        <p class="text-sm text-gray-400">View and manage guests across all your events.</p>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    @if($guests->isEmpty())
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 p-12 text-center shadow-xl shadow-gray-900/40">
            <div class="mx-auto max-w-md space-y-3">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-800">
                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white">No Guests Yet</h3>
                <p class="text-sm text-gray-400">Start by creating an event and adding guests to it.</p>
                <a href="{{ route('events.index') }}" class="mt-4 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-400">
                    View Events
                </a>
            </div>
        </section>
    @else
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40">
            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <table class="w-full min-w-[640px]">
                    <thead class="border-b border-gray-800">
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-400">
                            <th class="px-4 sm:px-6 py-3 sm:py-4 font-semibold">Name</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 font-semibold hidden md:table-cell">Email</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 font-semibold hidden sm:table-cell">Event</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 font-semibold">RSVP Status</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 font-semibold hidden lg:table-cell">Added</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @foreach($guests as $guest)
                            <tr class="text-xs sm:text-sm text-gray-300 transition hover:bg-gray-800/40">
                                <td class="px-4 sm:px-6 py-3 sm:py-4">
                                    <p class="font-medium text-white truncate max-w-[150px] sm:max-w-none">{{ $guest->name }}</p>
                                    <p class="text-xs text-gray-400 md:hidden truncate">{{ $guest->email }}</p>
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 hidden md:table-cell">
                                    <a href="mailto:{{ $guest->email }}" class="text-sky-400 hover:underline truncate block max-w-[200px]">{{ $guest->email }}</a>
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 hidden sm:table-cell">
                                    @if($guest->event)
                                        <a href="{{ route('events.show', $guest->event) }}" class="text-emerald-400 hover:underline">
                                            {{ $guest->event->title ?? $guest->event->name ?? 'Event #' . $guest->event_id }}
                                        </a>
                                    @else
                                        <span class="text-gray-500">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $rsvp = $guest->rsvps->first();
                                        $statusColor = match($rsvp?->status ?? 'pending') {
                                            'accepted' => 'bg-emerald-500/20 text-emerald-400',
                                            'declined' => 'bg-red-500/20 text-red-400',
                                            default => 'bg-gray-500/20 text-gray-400'
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusColor }}">
                                        {{ ucfirst($rsvp?->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">
                                    {{ $guest->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($guests->hasPages())
                <div class="border-t border-gray-800 px-6 py-4">
                    {{ $guests->links() }}
                </div>
            @endif
        </section>
    @endif
</div>
@endsection
