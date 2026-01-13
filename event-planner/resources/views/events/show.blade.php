@extends('layouts.app')

@section('title', $event->title ?? $event->name ?? 'Event Details')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
            {{ $event->title ?? $event->name ?? 'Event Details' }}
        </h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('events.edit', $event->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded shadow-sm hover:bg-indigo-700">
                <i class="bi bi-pencil mr-2"></i> Edit
            </a>
            <a href="{{ route('events.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border rounded text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-600">
                <i class="bi bi-arrow-left mr-2"></i> Back to Events
            </a>
        </div>
    </div>

    <!-- Event Header -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                            {{ $event->title ?? $event->name ?? 'Untitled Event' }}
                        </h2>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            {{ $event->description ?? 'No description provided' }}
                        </p>
                        <div class="flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                            <div class="flex items-center">
                                <i class="bi bi-calendar-event mr-1"></i>
                                {{ optional($event->event_date)->format('M d, Y') ?? 'Date not set' }}
                            </div>
                            <div class="flex items-center">
                                <i class="bi bi-clock mr-1"></i>
                                {{ optional($event->event_time)->format('h:i A') ?? 'Time not set' }}
                            </div>
                            <div class="flex items-center">
                                <i class="bi bi-geo-alt mr-1"></i>
                                {{ $event->location ?? 'Location not set' }}
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="badge 
                            @if($event->status === 'completed') badge-success 
                            @elseif($event->status === 'confirmed') badge-primary 
                            @elseif($event->status === 'planning') badge-warning 
                            @else badge-danger @endif">
                            {{ ucfirst($event->status ?? 'planning') }}
                        </span>
                        <div class="mt-2 text-lg font-semibold text-gray-900 dark:text-white">
                            ₹{{ number_format($event->budget ?? 0, 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="font-medium text-gray-800 dark:text-white mb-3">Event Overview</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Event Type:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ ucfirst($event->type ?? 'event') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Guests:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $event->guests_count ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Vendors:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $event->vendors_count ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Budget:</span>
                        <span class="font-medium text-gray-900 dark:text-white">₹{{ number_format($event->budget ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Spent:</span>
                        <span class="font-medium text-gray-900 dark:text-white">₹{{ number_format($event->expenses_sum_amount ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Remaining:</span>
                        <span class="font-medium text-gray-900 dark:text-white">₹{{ number_format(($event->budget ?? 0) - ($event->expenses_sum_amount ?? 0), 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('events.guests.import.form', $event->id) }}" class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center hover:shadow-md transition-shadow">
            <i class="bi bi-people text-2xl text-indigo-600 dark:text-indigo-400 mb-2"></i>
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Import Guests</div>
        </a>
        <a href="{{ route('budgets.create') }}?event_id={{ $event->id }}" class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center hover:shadow-md transition-shadow">
            <i class="bi bi-currency-dollar text-2xl text-green-600 dark:text-green-400 mb-2"></i>
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Add Budget</div>
        </a>
        <a href="{{ route('expenses.create') }}?event_id={{ $event->id }}" class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center hover:shadow-md transition-shadow">
            <i class="bi bi-receipt text-2xl text-red-600 dark:text-red-400 mb-2"></i>
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Add Expense</div>
        </a>
        <a href="{{ route('communications.create') }}?event_id={{ $event->id }}" class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 text-center hover:shadow-md transition-shadow">
            <i class="bi bi-envelope text-2xl text-blue-600 dark:text-blue-400 mb-2"></i>
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Send Message</div>
        </a>
    </div>

    <!-- Tabs -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="border-b border-gray-200 dark:border-gray-700">
            <nav class="flex space-x-8 px-6">
                <button class="tab active" data-tab="overview">Overview</button>
                <button class="tab" data-tab="guests">Guests ({{ $event->guests_count ?? 0 }})</button>
                <button class="tab" data-tab="vendors">Vendors ({{ $event->vendors_count ?? 0 }})</button>
                <button class="tab" data-tab="budget">Budget & Expenses</button>
                <button class="tab" data-tab="timeline">Timeline</button>
                <button class="tab" data-tab="seating">Seating</button>
            </nav>
        </div>

        <div class="p-6">
            <!-- Overview Tab -->
            <div id="overview-tab" class="tab-content active">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Event Details</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $event->description ?? 'No description provided' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Location</label>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $event->location ?? 'Not specified' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Event Type</label>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ ucfirst($event->type ?? 'event') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ ucfirst($event->status ?? 'planning') }}</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Budget Overview</h3>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Total Budget</span>
                                <span class="text-sm font-medium">₹{{ number_format($event->budget ?? 0, 2) }}</span>
                            </div>
                            <div class="progress-bar mb-2">
                                <div class="progress-bar-fill" style="width: {{ $event->budget ? ($event->expenses_sum_amount / $event->budget) * 100 : 0 }}%"></div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600 dark:text-gray-300">Spent: ₹{{ number_format($event->expenses_sum_amount ?? 0, 2) }}</span>
                                <span class="text-sm text-gray-600 dark:text-gray-300">Remaining: ₹{{ number_format(($event->budget ?? 0) - ($event->expenses_sum_amount ?? 0), 2) }}</span>
                            </div>
                        </div>
                        
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mt-4 mb-2">Recent Activity</h3>
                        <div class="space-y-2">
                            @forelse($event->activityLogs ?? collect() as $log)
                                <div class="flex items-center p-2 bg-white dark:bg-gray-600 rounded">
                                    <div class="flex-shrink-0 w-2 h-2 bg-indigo-500 rounded-full mr-3"></div>
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-300">{{ $log->description }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $log->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400">No recent activity</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guests Tab -->
            <div id="guests-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Guests</h3>
                    <a href="{{ route('guests.create') }}?event_id={{ $event->id }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded text-sm">
                        <i class="bi bi-plus mr-1"></i> Add Guest
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">RSVP</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($event->guests ?? collect() as $guest)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $guest->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $guest->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $guest->phone ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="badge 
                                        @if($guest->rsvp_status === 'confirmed') badge-success 
                                        @elseif($guest->rsvp_status === 'pending') badge-warning 
                                        @elseif($guest->rsvp_status === 'declined') badge-danger 
                                        @else badge-primary @endif">
                                        {{ ucfirst($guest->rsvp_status ?? 'pending') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('guests.edit', $guest->id) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    No guests added yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Vendors Tab -->
            <div id="vendors-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Vendors</h3>
                    <a href="{{ route('vendors.create') }}?event_id={{ $event->id }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded text-sm">
                        <i class="bi bi-plus mr-1"></i> Add Vendor
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($event->vendors ?? collect() as $vendor)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center">
                                <i class="bi bi-people text-indigo-600 dark:text-indigo-300"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900 dark:text-white">{{ $vendor->name }}</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $vendor->service_type ?? 'Service' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $vendor->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex justify-between items-center">
                            <span class="text-sm text-gray-600 dark:text-gray-300">₹{{ number_format($vendor->pivot->cost ?? 0, 2) }}</span>
                            <a href="{{ route('vendors.edit', $vendor->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">View</a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-8">
                        <i class="bi bi-people text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500 dark:text-gray-400">No vendors added yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Budget Tab -->
            <div id="budget-tab" class="tab-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Budget Categories</h3>
                        <div class="space-y-3">
                            @forelse($event->budgets ?? collect() as $budget)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $budget->category ?? 'Uncategorized' }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $budget->description ?? '' }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-medium">₹{{ number_format($budget->amount, 2) }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        Spent: ₹{{ number_format($budget->expenses_sum_amount ?? 0, 2) }}
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded text-center text-gray-500 dark:text-gray-400">
                                No budget categories set.
                            </div>
                            @endforelse
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Recent Expenses</h3>
                        <div class="space-y-3">
                            @forelse($event->expenses ?? collect() as $expense)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $expense->description ?? 'Expense' }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $expense->category ?? 'General' }} • {{ $expense->created_at->format('M d, Y') }}
                                    </div>
                                </div>
                                <div class="font-medium text-red-600 dark:text-red-400">
                                    -₹{{ number_format($expense->amount, 2) }}
                                </div>
                            </div>
                            @empty
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded text-center text-gray-500 dark:text-gray-400">
                                No expenses recorded.
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Tab -->
            <div id="timeline-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Event Timeline</h3>
                    <a href="{{ route('timelines.create') }}?event_id={{ $event->id }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded text-sm">
                        <i class="bi bi-plus mr-1"></i> Add Timeline Item
                    </a>
                </div>
                
                <div class="space-y-4">
                    @forelse($event->timelines ?? collect() as $timeline)
                    <div class="border-l-2 border-indigo-500 pl-4 py-2">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-indigo-500 rounded-full mr-3"></div>
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900 dark:text-white">{{ $timeline->title ?? 'Timeline Item' }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300">{{ $timeline->description ?? '' }}</p>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ optional($timeline->date)->format('M d, Y') ?? 'No date' }} • 
                                    {{ optional($timeline->time)->format('h:i A') ?? 'No time' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                        <i class="bi bi-timeline text-4xl mb-2"></i>
                        <p>No timeline items created yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Seating Tab -->
            <div id="seating-tab" class="tab-content hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Seating Arrangement</h3>
                    <a href="{{ route('seating-arrangements.create') }}?event_id={{ $event->id }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded text-sm">
                        <i class="bi bi-plus mr-1"></i> Create Arrangement
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-medium text-gray-900 dark:text-white mb-3">Tables</h4>
                        <div class="space-y-2">
                            @forelse($event->tables ?? collect() as $table)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">Table {{ $table->table_number }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $table->guests_count ?? 0 }} of {{ $table->capacity }} seats
                                    </div>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-300">
                                    {{ $table->seating_arrangement->name ?? 'Arrangement' }}
                                </div>
                            </div>
                            @empty
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded text-center text-gray-500 dark:text-gray-400">
                                No tables created yet.
                            </div>
                            @endforelse
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="font-medium text-gray-900 dark:text-white mb-3">Guests by Table</h4>
                        <div class="space-y-2">
                            @forelse($event->tables ?? collect() as $table)
                            @if($table->guests && $table->guests->count() > 0)
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                <div class="font-medium text-gray-900 dark:text-white mb-2">Table {{ $table->table_number }}</div>
                                <div class="space-y-1">
                                    @foreach($table->guests as $guest)
                                    <div class="text-sm text-gray-600 dark:text-gray-300">{{ $guest->name }}</div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            @empty
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded text-center text-gray-500 dark:text-gray-400">
                                No seating arrangements made yet.
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabs = document.querySelectorAll('.tab');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all tabs and contents
            tabs.forEach(t => t.classList.remove('active'));
            tabContents.forEach(c => c.classList.add('hidden'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Show corresponding content
            const tabId = this.getAttribute('data-tab');
            document.getElementById(`${tabId}-tab`).classList.remove('hidden');
        });
    });

    // Initialize tooltips
    document.querySelectorAll('[data-tooltip]').forEach(element => {
        element.addEventListener('mouseenter', function() {
            // Create tooltip
            let tooltip = document.getElementById('dynamic-tooltip');
            if (!tooltip) {
                tooltip = document.createElement('div');
                tooltip.id = 'dynamic-tooltip';
                tooltip.className = 'fixed z-50 px-2 py-1 text-xs text-white bg-gray-900 rounded shadow-lg';
                document.body.appendChild(tooltip);
            }
            
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.classList.remove('hidden');
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.getElementById('dynamic-tooltip');
            if (tooltip) {
                tooltip.classList.add('hidden');
            }
        });
    });
});
</script>
@endsection