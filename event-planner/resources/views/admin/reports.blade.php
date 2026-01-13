@extends('layouts.app')

@section('header')
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">System Reports</h1>
        <p class="text-sm text-gray-400">Platform analytics and insights</p>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Overview Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Events</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ $totalEvents }}</p>
                    </div>
                    <div class="w-14 h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-calendar-event text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Users</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ $totalUsers }}</p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-people text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Vendors</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ $totalVendors }}</p>
                    </div>
                    <div class="w-14 h-14 bg-purple-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-building text-3xl text-purple-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Budget</p>
                        <p class="text-2xl font-bold text-white mt-2">₹{{ number_format($totalBudget / 1000, 0) }}k</p>
                    </div>
                    <div class="w-14 h-14 bg-amber-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-currency-rupee text-3xl text-amber-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Monthly Events Chart -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <h3 class="text-lg font-semibold text-white mb-6">Monthly Events</h3>
                <div class="space-y-4">
                    @foreach($monthlyEvents as $monthData)
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-400">{{ $monthData['month'] }}</span>
                                <span class="text-sm font-medium text-white">{{ $monthData['events'] }} events</span>
                            </div>
                            <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-sky-500 to-emerald-500 rounded-full" 
                                    style="width: {{ $totalEvents > 0 ? ($monthData['events'] / $totalEvents) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Event Types Breakdown -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <h3 class="text-lg font-semibold text-white mb-6">Event Types</h3>
                <div class="space-y-4">
                    @foreach($eventTypes as $type)
                        @php
                            $percentage = $totalEvents > 0 ? ($type->count / $totalEvents) * 100 : 0;
                            $colors = [
                                'wedding' => 'from-pink-500 to-rose-500',
                                'corporate' => 'from-blue-500 to-cyan-500',
                                'birthday' => 'from-purple-500 to-fuchsia-500',
                                'conference' => 'from-emerald-500 to-teal-500',
                            ];
                            $gradient = $colors[$type->type] ?? 'from-sky-500 to-indigo-500';
                        @endphp
                        
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-400 capitalize">{{ $type->type ?? 'Other' }}</span>
                                <span class="text-sm font-medium text-white">{{ $type->count }} ({{ number_format($percentage, 1) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                <div class="h-full bg-gradient-to-r {{ $gradient }} rounded-full" 
                                    style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
            <h3 class="text-lg font-semibold text-white mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.users') }}" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-people text-2xl text-sky-400 mb-2"></i>
                    <p class="text-sm text-white">View Users</p>
                </a>
                <a href="{{ route('admin.events') }}" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-calendar-event text-2xl text-emerald-400 mb-2"></i>
                    <p class="text-sm text-white">View Events</p>
                </a>
                <a href="{{ route('admin.vendors.index') }}" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-building text-2xl text-purple-400 mb-2"></i>
                    <p class="text-sm text-white">View Vendors</p>
                </a>
                <a href="{{ route('admin.activity-logs') }}" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-clock-history text-2xl text-amber-400 mb-2"></i>
                    <p class="text-sm text-white">Activity Logs</p>
                </a>
            </div>
        </div>
    </div>
@endsection
