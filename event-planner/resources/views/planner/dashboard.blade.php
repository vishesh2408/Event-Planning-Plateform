@extends('layouts.app')

@section('title', 'Planner Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8">
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-xl sm:text-2xl font-semibold text-white">Planner Dashboard</h1>
      <p class="text-xs sm:text-sm text-gray-400 mt-1">Manage your events, guests, vendors, and budgets</p>
    </div>
    <a href="{{ route('events.create') }}" class="w-full sm:w-auto px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition text-center text-sm sm:text-base">
      Create Event
    </a>
  </div>

  <!-- Quick Stats -->
  <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6">
    <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-3 sm:p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xl sm:text-2xl font-bold text-white">{{ $myEvents->count() }}</div>
          <div class="text-xs sm:text-sm text-gray-400 mt-1">My Events</div>
        </div>
        <div class="text-emerald-500">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold text-white">{{ $totalGuests }}</div>
          <div class="text-sm text-gray-400 mt-1">Total Guests</div>
        </div>
        <div class="text-sky-500">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold text-white">{{ $assignedVendors }}</div>
          <div class="text-sm text-gray-400 mt-1">Assigned Vendors</div>
        </div>
        <div class="text-purple-500">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
          </svg>
        </div>
      </div>
    </div>

    <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-4">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-2xl font-bold text-white">₹{{ number_format($totalBudget / 1000, 1) }}k</div>
          <div class="text-sm text-gray-400 mt-1">Total Budget</div>
        </div>
        <div class="text-orange-500">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>
    </div>
  </div>

  <!-- Upcoming Events -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6">
    <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-4 sm:p-5">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-base sm:text-lg font-medium text-white">Upcoming Events</h3>
        <a href="{{ route('events.index') }}" class="text-sm text-emerald-400 hover:text-emerald-300">View All</a>
      </div>
      
      @forelse($upcomingEvents as $event)
        <div class="mb-4 pb-4 border-b border-gray-800 last:border-0 last:mb-0 last:pb-0">
          <div class="flex items-center justify-between">
            <div class="flex-1">
              <a href="{{ route('events.show', $event->id) }}" class="text-white hover:text-emerald-400 font-medium">
                {{ $event->name }}
              </a>
              <div class="flex items-center gap-3 mt-1 text-sm text-gray-400">
                <span>{{ $event->event_date->format('M j, Y') }}</span>
                <span>•</span>
                <span>{{ $event->guests_count ?? 0 }} guests</span>
              </div>
            </div>
            <a href="{{ route('events.show', $event->id) }}" class="px-3 py-1 bg-gray-800 hover:bg-gray-700 text-white text-sm rounded transition">
              Manage
            </a>
          </div>
        </div>
      @empty
        <div class="text-center py-6 text-gray-400">
          No upcoming events. <a href="{{ route('events.create') }}" class="text-emerald-400 hover:text-emerald-300">Create one now</a>
        </div>
      @endforelse
    </div>

    <!-- Recent Activity -->
    <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-5">
      <h3 class="text-lg font-medium text-white mb-4">RSVP Status</h3>
      
      @if($totalRsvps > 0)
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-gray-400">Confirmed</span>
            <span class="text-emerald-400 font-medium">{{ $confirmedRsvps }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-gray-400">Pending</span>
            <span class="text-orange-400 font-medium">{{ $pendingRsvps }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-gray-400">Declined</span>
            <span class="text-red-400 font-medium">{{ $declinedRsvps }}</span>
          </div>
          <div class="pt-3 border-t border-gray-800">
            <div class="flex items-center justify-between font-semibold">
              <span class="text-white">Total</span>
              <span class="text-white">{{ $totalRsvps }}</span>
            </div>
          </div>
        </div>
      @else
        <div class="text-center py-6 text-gray-400">
          No RSVPs yet
        </div>
      @endif
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-5">
    <h3 class="text-lg font-medium text-white mb-4">Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
      <a href="{{ route('events.create') }}" class="flex flex-col items-center justify-center p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition text-center">
        <svg class="w-6 h-6 text-emerald-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span class="text-sm text-white">New Event</span>
      </a>
      
      <a href="{{ route('guests.index') }}" class="flex flex-col items-center justify-center p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition text-center">
        <svg class="w-6 h-6 text-sky-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span class="text-sm text-white">Manage Guests</span>
      </a>
      
      <a href="{{ route('vendors.index') }}" class="flex flex-col items-center justify-center p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition text-center">
        <svg class="w-6 h-6 text-purple-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
        <span class="text-sm text-white">Vendors</span>
      </a>
      
      <a href="{{ route('calendar') }}" class="flex flex-col items-center justify-center p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition text-center">
        <svg class="w-6 h-6 text-orange-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-sm text-white">Calendar</span>
      </a>
    </div>
  </div>
</div>
@endsection
