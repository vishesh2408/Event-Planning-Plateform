@extends('layouts.app')

@section('header')
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel / Users</p>
        <h1 class="text-3xl font-semibold text-white">{{ $user->name }}</h1>
        <p class="text-sm text-gray-400">User details and activity</p>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Back Button -->
        <div>
            <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-2 text-sky-400 hover:text-sky-300 transition-colors">
                <i class="bi bi-arrow-left"></i>
                <span class="text-sm">Back to Users</span>
            </a>
        </div>

        <!-- User Profile Card -->
        <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
            <div class="bg-gradient-to-br from-sky-600/20 to-purple-600/20 p-6 border-b border-gray-800">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 bg-gradient-to-br from-sky-500 to-purple-500 rounded-full flex items-center justify-center text-white text-4xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                        <p class="text-gray-300 mt-1">{{ $user->email }}</p>
                        <div class="mt-3 flex items-center gap-3">
                            @if($user->role === 'planner')
                                <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full">Planner</span>
                            @elseif($user->role === 'vendor')
                                <span class="px-3 py-1 bg-purple-500/10 text-purple-400 text-xs font-medium rounded-full">Vendor</span>
                            @elseif($user->role === 'guest')
                                <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full">Guest</span>
                            @else
                                <span class="px-3 py-1 bg-gray-500/10 text-gray-400 text-xs font-medium rounded-full">{{ ucfirst($user->role) }}</span>
                            @endif
                            <span class="text-sm text-gray-400">
                                <i class="bi bi-calendar3 mr-1"></i>
                                Joined {{ \Carbon\Carbon::parse($user->created_at)->format('M j, Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Basic Info -->
                <div class="space-y-3">
                    <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Contact Information</h3>
                    <div class="space-y-2">
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm text-white">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Phone</p>
                            <p class="text-sm text-white">{{ $user->phone ?? 'Not provided' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Account Status -->
                <div class="space-y-3">
                    <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Account Status</h3>
                    <div class="space-y-2">
                        <div>
                            <p class="text-xs text-gray-500">Email Verified</p>
                            <p class="text-sm text-white">
                                @if($user->email_verified_at)
                                    <span class="text-emerald-400"><i class="bi bi-check-circle mr-1"></i>Verified</span>
                                @else
                                    <span class="text-amber-400"><i class="bi bi-exclamation-circle mr-1"></i>Not Verified</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Last Login</p>
                            <p class="text-sm text-white">{{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->diffForHumans() : 'Never' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Activity Stats -->
                <div class="space-y-3">
                    <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Activity</h3>
                    <div class="space-y-2">
                        @if($user->role === 'planner')
                            <div>
                                <p class="text-xs text-gray-500">Events Created</p>
                                <p class="text-sm text-white font-medium">{{ $user->events->count() }}</p>
                            </div>
                        @elseif($user->role === 'guest')
                            <div>
                                <p class="text-xs text-gray-500">Events Invited</p>
                                <p class="text-sm text-white font-medium">{{ $user->guestRecords->count() }}</p>
                            </div>
                        @elseif($user->role === 'vendor')
                            <div>
                                <p class="text-xs text-gray-500">Events Assigned</p>
                                <p class="text-sm text-white font-medium">{{ $user->vendorRecords->count() }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Role-Specific Content -->
        @if($user->role === 'planner' && $user->events->isNotEmpty())
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">Events Created</h3>
                </div>
                <div class="divide-y divide-gray-800">
                    @foreach($user->events as $event)
                        <div class="p-6 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="text-base font-medium text-white">{{ $event->name }}</h4>
                                    <div class="flex flex-wrap gap-4 text-sm text-gray-400 mt-2">
                                        <span><i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($event->event_date)->format('M j, Y') }}</span>
                                        <span><i class="bi bi-geo-alt mr-1"></i>{{ $event->location ?? 'TBA' }}</span>
                                        <span><i class="bi bi-people mr-1"></i>{{ $event->guests->count() }} guests</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 {{ \Carbon\Carbon::parse($event->event_date)->isFuture() ? 'bg-emerald-500/10 text-emerald-400' : 'bg-gray-600/20 text-gray-400' }} text-xs font-medium rounded-full">
                                    {{ \Carbon\Carbon::parse($event->event_date)->isFuture() ? 'Upcoming' : 'Past' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($user->role === 'guest' && $user->guestRecords->isNotEmpty())
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">Event Invitations</h3>
                </div>
                <div class="divide-y divide-gray-800">
                    @foreach($user->guestRecords as $guestRecord)
                        <div class="p-6 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="text-base font-medium text-white">{{ $guestRecord->event->name }}</h4>
                                    <div class="flex flex-wrap gap-4 text-sm text-gray-400 mt-2">
                                        <span><i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($guestRecord->event->event_date)->format('M j, Y') }}</span>
                                        <span><i class="bi bi-geo-alt mr-1"></i>{{ $guestRecord->event->location ?? 'TBA' }}</span>
                                    </div>
                                </div>
                                @if($guestRecord->rsvp_status)
                                    @if($guestRecord->rsvp_status === 'accepted')
                                        <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full">Accepted</span>
                                    @elseif($guestRecord->rsvp_status === 'declined')
                                        <span class="px-3 py-1 bg-red-500/10 text-red-400 text-xs font-medium rounded-full">Declined</span>
                                    @else
                                        <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full">{{ ucfirst($guestRecord->rsvp_status) }}</span>
                                    @endif
                                @else
                                    <span class="px-3 py-1 bg-gray-600/20 text-gray-400 text-xs font-medium rounded-full">Pending</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($user->role === 'vendor' && $user->vendorRecords->isNotEmpty())
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">Assigned Events</h3>
                </div>
                <div class="divide-y divide-gray-800">
                    @foreach($user->vendorRecords as $vendorRecord)
                        <div class="p-6 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="text-base font-medium text-white">{{ $vendorRecord->event->name }}</h4>
                                    <div class="flex flex-wrap gap-4 text-sm text-gray-400 mt-2">
                                        <span><i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($vendorRecord->event->event_date)->format('M j, Y') }}</span>
                                        <span><i class="bi bi-briefcase mr-1"></i>{{ $vendorRecord->service_type ?? 'Service' }}</span>
                                        @if($vendorRecord->cost)
                                            <span><i class="bi bi-currency-rupee mr-1"></i>{{ number_format($vendorRecord->cost) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
            <h3 class="text-lg font-semibold text-white mb-4">Admin Actions</h3>
            <div class="flex flex-wrap gap-3">
                <button class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="bi bi-pencil mr-2"></i>Edit User
                </button>
                <button class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="bi bi-key mr-2"></i>Reset Password
                </button>
                <button class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="bi bi-ban mr-2"></i>Suspend Account
                </button>
                <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="bi bi-trash mr-2"></i>Delete User
                </button>
            </div>
        </div>
    </div>
@endsection
