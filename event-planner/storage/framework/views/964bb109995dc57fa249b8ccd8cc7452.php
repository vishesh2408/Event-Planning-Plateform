

<?php $__env->startSection('title', 'Events'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Events</h1>
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('events.create')); ?>" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded shadow-sm hover:bg-indigo-700 transition-colors">
                <i class="bi bi-plus-circle mr-2"></i> Create Event
            </a>
            <button id="filter-toggle" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border rounded text-gray-700 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-600">
                <i class="bi bi-filter mr-2"></i> Filters
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div id="filters" class="hidden mb-6 p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Event Type</label>
                <select class="form-select w-full" id="filter-type">
                    <option value="">All Types</option>
                    <option value="wedding">Wedding</option>
                    <option value="corporate">Corporate</option>
                    <option value="birthday">Birthday</option>
                    <option value="conference">Conference</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select class="form-select w-full" id="filter-status">
                    <option value="">All Statuses</option>
                    <option value="planning">Planning</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date Range</label>
                <input type="date" class="form-input w-full" id="filter-start-date">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">&nbsp;</label>
                <input type="date" class="form-input w-full" id="filter-end-date">
            </div>
        </div>
        <div class="mt-4 flex justify-end gap-2">
            <button id="clear-filters" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded hover:bg-gray-300 dark:hover:bg-gray-600">Clear</button>
            <button id="apply-filters" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Apply</button>
        </div>
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="text-sm text-gray-500 dark:text-gray-400">Total Events</div>
            <div class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($events->count()); ?></div>
        </div>
        <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="text-sm text-gray-500 dark:text-gray-400">Upcoming</div>
            <div class="mt-2 text-2xl font-bold text-green-600"><?php echo e($events->where('event_date', '>=', now())->count()); ?></div>
        </div>
        <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="text-sm text-gray-500 dark:text-gray-400">This Month</div>
            <div class="mt-2 text-2xl font-bold text-blue-600"><?php echo e($events->whereBetween('event_date', [now()->startOfMonth(), now()->endOfMonth()])->count()); ?></div>
        </div>
        <div class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="text-sm text-gray-500 dark:text-gray-400">Budget Spent</div>
            <div class="mt-2 text-2xl font-bold text-purple-600">₹<?php echo e(number_format($events->sum('budget'), 2)); ?></div>
        </div>
    </div>

    <!-- Events List -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Event</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Budget</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors interactive-card" data-event-id="<?php echo e($event->id); ?>">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-calendar-event text-indigo-600 dark:text-indigo-300"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e($event->title ?? $event->name); ?></div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(Str::limit($event->description, 50)); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white"><?php echo e(optional($event->event_date)->format('M d, Y') ?? '-'); ?></div>
                            <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo e(optional($event->event_time)->format('h:i A') ?? '-'); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge badge-primary"><?php echo e(ucfirst($event->type ?? 'event')); ?></span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="badge 
                                <?php if($event->status === 'completed'): ?> badge-success 
                                <?php elseif($event->status === 'confirmed'): ?> badge-primary 
                                <?php elseif($event->status === 'planning'): ?> badge-warning 
                                <?php else: ?> badge-danger <?php endif; ?>">
                                <?php echo e(ucfirst($event->status ?? 'planning')); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            ₹<?php echo e(number_format($event->budget ?? 0, 2)); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="<?php echo e(route('events.show', $event->id)); ?>" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                    <i class="bi bi-eye" data-tooltip="View Event"></i>
                                </a>
                                <a href="<?php echo e(route('events.edit', $event->id)); ?>" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300">
                                    <i class="bi bi-pencil" data-tooltip="Edit Event"></i>
                                </a>
                                <form action="<?php echo e(route('events.destroy', $event->id)); ?>" method="POST" class="inline delete-form">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300" data-tooltip="Delete Event">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                            No events found. <a href="<?php echo e(route('events.create')); ?>" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Create your first event</a>.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if(method_exists($events, 'links')): ?>
        <div class="px-6 py-3 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
            <?php echo e($events->links()); ?>

        </div>
        <?php endif; ?>
    </div>

    <!-- Quick Stats Chart -->
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
            <h3 class="text-lg font-medium text-gray-800 dark:text-white mb-4">Events by Type</h3>
            <canvas id="eventTypeChart" height="200"></canvas>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">
            <h3 class="text-lg font-medium text-gray-800 dark:text-white mb-4">Monthly Events</h3>
            <canvas id="monthlyEventsChart" height="200"></canvas>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle filters
    const filterToggle = document.getElementById('filter-toggle');
    const filters = document.getElementById('filters');
    
    filterToggle.addEventListener('click', function() {
        filters.classList.toggle('hidden');
    });

    // Clear filters
    document.getElementById('clear-filters').addEventListener('click', function() {
        document.getElementById('filter-type').value = '';
        document.getElementById('filter-status').value = '';
        document.getElementById('filter-start-date').value = '';
        document.getElementById('filter-end-date').value = '';
    });

    // Apply filters (in a real app, this would make an AJAX request)
    document.getElementById('apply-filters').addEventListener('click', function() {
        // In a real implementation, you would collect filter values and make an AJAX request
        console.log('Applying filters:', {
            type: document.getElementById('filter-type').value,
            status: document.getElementById('filter-status').value,
            startDate: document.getElementById('filter-start-date').value,
            endDate: document.getElementById('filter-end-date').value
        });
    });

    // Delete confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this event?')) {
                form.submit();
            }
        });
    });

    // Event row click to view
    document.querySelectorAll('tbody tr').forEach(row => {
        row.addEventListener('click', function(e) {
            // Don't trigger if clicking on action buttons
            if (e.target.closest('a, button, form')) return;
            
            const eventId = this.getAttribute('data-event-id');
            if (eventId) {
                window.location.href = `/events/${eventId}`;
            }
        });
    });

    // Initialize charts
    initCharts();
});

function initCharts() {
    // Event type chart
    const eventTypeCtx = document.getElementById('eventTypeChart')?.getContext('2d');
    if (eventTypeCtx) {
        new Chart(eventTypeCtx, {
            type: 'doughnut',
            data: {
                labels: ['Wedding', 'Corporate', 'Birthday', 'Conference', 'Other'],
                datasets: [{
                    data: [35, 25, 20, 15, 5],
                    backgroundColor: [
                        '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Monthly events chart
    const monthlyCtx = document.getElementById('monthlyEventsChart')?.getContext('2d');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Events',
                    data: [12, 19, 3, 5, 2, 3],
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/events/index.blade.php ENDPATH**/ ?>