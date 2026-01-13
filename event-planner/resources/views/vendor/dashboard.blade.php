@extends('layouts.app')

@section('header')
    <div class="space-y-1 px-4 sm:px-0">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Vendor Portal</p>
        <h1 class="text-2xl sm:text-3xl font-semibold text-white">Vendor Dashboard</h1>
        <p class="text-sm text-gray-400">Manage your vendor profile and view event bookings.</p>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Quick Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-4 sm:p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm text-gray-400">Assigned Events</p>
                        <p class="text-2xl sm:text-3xl font-bold text-white mt-1">{{ $vendorEventsCount ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-sky-500/10 rounded-xl">
                        <i class="bi bi-calendar-event text-2xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Pending Tasks</p>
                        <p class="text-3xl font-bold text-white mt-1">{{ $pendingTasks ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-emerald-500/10 rounded-xl">
                        <i class="bi bi-clipboard-check text-2xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Files Uploaded</p>
                        <p class="text-3xl font-bold text-white mt-1">{{ $filesUploaded ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-purple-500/10 rounded-xl">
                        <i class="bi bi-file-earmark-arrow-up text-2xl text-purple-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Rating</p>
                        <p class="text-3xl font-bold text-white mt-1">{{ $avgRating ? number_format($avgRating, 2) : 'N/A' }}</p>
                    </div>
                    <div class="p-3 bg-amber-500/10 rounded-xl">
                        <i class="bi bi-star-fill text-2xl text-amber-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Tasks & Events -->
            <div class="lg:col-span-2 space-y-6">
                <!-- My Tasks -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-semibold text-white">My Tasks</h3>
                        <span class="text-xs px-3 py-1 bg-emerald-500/10 text-emerald-400 rounded-full">{{ $pendingTasks ?? 0 }} Pending</span>
                    </div>

                    @if(isset($tasks) && $tasks->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($tasks as $task)
                                <div class="p-4 border border-gray-800 rounded-xl hover:border-gray-700 transition-colors">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <h4 class="text-sm font-medium text-white">{{ $task->title }}</h4>
                                                @if($task->status === 'pending')
                                                    <span class="text-xs px-2 py-0.5 bg-amber-500/10 text-amber-400 rounded-full">Pending</span>
                                                @elseif($task->status === 'completed')
                                                    <span class="text-xs px-2 py-0.5 bg-emerald-500/10 text-emerald-400 rounded-full">Completed</span>
                                                @else
                                                    <span class="text-xs px-2 py-0.5 bg-sky-500/10 text-sky-400 rounded-full">In Progress</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-400 mb-2">{{ $task->description }}</p>
                                            <div class="flex items-center gap-4 text-xs text-gray-500">
                                                <span><i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</span>
                                                <span><i class="bi bi-building mr-1"></i>{{ $task->event->name ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                        <button class="text-sky-400 hover:text-sky-300 text-xs">
                                            Update
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-800/50 rounded-full mb-4">
                                <i class="bi bi-clipboard-check text-3xl text-gray-600"></i>
                            </div>
                            <p class="text-gray-400 text-sm">No tasks assigned yet</p>
                        </div>
                    @endif
                </div>

                <!-- Assigned Events -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Assigned Events</h3>

                    @if(isset($vendorEvents) && $vendorEvents->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($vendorEvents as $event)
                                <div class="p-4 border border-gray-800 rounded-xl hover:border-gray-700 transition-colors">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="text-sm font-medium text-white mb-2">{{ $event->name }}</h4>
                                            <div class="flex flex-wrap gap-4 text-xs text-gray-400">
                                                <span><i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</span>
                                                <span><i class="bi bi-clock mr-1"></i>{{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</span>
                                                <span><i class="bi bi-geo-alt mr-1"></i>{{ $event->location }}</span>
                                            </div>
                                        </div>
                                        <a href="{{ route('events.show', $event->id) }}" class="text-sky-400 hover:text-sky-300 text-xs">
                                            View
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-800/50 rounded-full mb-4">
                                <i class="bi bi-calendar-event text-3xl text-gray-600"></i>
                            </div>
                            <p class="text-gray-400 text-sm">No events assigned yet</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Profile & Upload -->
            <div class="space-y-6">
                <!-- Vendor Profile -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Vendor Profile</h3>
                    @if($vendor)
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Name</p>
                                <p class="text-sm text-gray-200 font-medium">{{ $vendor->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Service Type</p>
                                <p class="text-sm text-gray-200">{{ $vendor->service_type }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Contact</p>
                                <p class="text-sm text-gray-200">{{ $vendor->phone ?? $vendor->email }}</p>
                            </div>
                            <a href="{{ route('vendors.show', $vendor->id) }}" class="inline-block text-sm text-sky-400 hover:text-sky-300">
                                View full profile →
                            </a>
                        </div>
                    @else
                        <p class="text-sm text-gray-400">No vendor record found. Please contact admin.</p>
                    @endif
                </div>

                <!-- File Upload -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Upload Files</h3>
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs text-gray-400 mb-2">Select Event</label>
                                <select class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-sm text-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                    <option>Choose event...</option>
                                    @if(isset($vendorEvents) && $vendorEvents->isNotEmpty())
                                        @foreach($vendorEvents as $event)
                                            <option value="{{ $event->id }}">{{ $event->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-400 mb-2">File Type</label>
                                <select class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-sm text-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                    <option>Contract</option>
                                    <option>Invoice</option>
                                    <option>Report</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-400 mb-2">Choose File</label>
                                <input type="file" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-sm text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-sky-500 file:text-white hover:file:bg-sky-600">
                            </div>
                            <button type="submit" class="w-full px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Upload File
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Recent Ratings -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Recent Ratings</h3>
                    @if(isset($ratings) && $ratings->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($ratings as $rating)
                                <div class="pb-4 border-b border-gray-800 last:border-0 last:pb-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm text-gray-200">{{ $rating->event->name ?? 'Event' }}</span>
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $rating->rating ? '-fill text-amber-400' : ' text-gray-600' }} text-xs"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($rating->review)
                                        <p class="text-xs text-gray-400 line-clamp-2">{{ $rating->review }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="bi bi-star text-3xl text-gray-600 mb-2"></i>
                            <p class="text-gray-400 text-xs">No ratings yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
