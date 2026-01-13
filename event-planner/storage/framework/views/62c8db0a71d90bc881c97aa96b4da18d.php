

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-emerald-400">Planner Dashboard</p>
        <h1 class="text-3xl font-semibold text-white">Seating Overview</h1>
        <p class="text-sm text-gray-400">Manage seating arrangements across all events</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Seating Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Tables</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalTables); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-purple-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-grid-3x3 text-3xl text-purple-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Seats</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalSeats); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-workspace text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Assigned Seats</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-2"><?php echo e($assignedSeats); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-check2-circle text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Seating Breakdown -->
        <?php if($myEvents->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Event Seating</h3>
                    <a href="<?php echo e(route('events.index')); ?>" class="text-sm text-emerald-400 hover:text-emerald-300">
                        View All Events →
                    </a>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $myEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $eventTables = $event->tables->count();
                            $eventSeats = $event->tables->sum('capacity');
                            $eventAssigned = 0;
                            foreach ($event->tables as $table) {
                                $eventAssigned += $table->tableGuests->count();
                            }
                            $percentAssigned = $eventSeats > 0 ? ($eventAssigned / $eventSeats) * 100 : 0;
                        ?>
                        
                        <div class="p-6 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start justify-between gap-6 mb-4">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-base font-medium text-white mb-1"><?php echo e($event->name); ?></h4>
                                    <p class="text-sm text-gray-400">
                                        <i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M j, Y')); ?>

                                    </p>
                                </div>
                                <a href="<?php echo e(route('events.seating.index', $event->id)); ?>" 
                                    class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    Manage Seating
                                </a>
                            </div>

                            <!-- Seating Stats -->
                            <div class="grid grid-cols-3 gap-4 mb-4">
                                <div class="p-3 bg-gray-800/50 rounded-xl text-center">
                                    <p class="text-2xl font-bold text-purple-400"><?php echo e($eventTables); ?></p>
                                    <p class="text-xs text-gray-500 mt-1">Tables</p>
                                </div>
                                <div class="p-3 bg-gray-800/50 rounded-xl text-center">
                                    <p class="text-2xl font-bold text-sky-400"><?php echo e($eventSeats); ?></p>
                                    <p class="text-xs text-gray-500 mt-1">Total Seats</p>
                                </div>
                                <div class="p-3 bg-gray-800/50 rounded-xl text-center">
                                    <p class="text-2xl font-bold text-emerald-400"><?php echo e($eventAssigned); ?></p>
                                    <p class="text-xs text-gray-500 mt-1">Assigned</p>
                                </div>
                            </div>

                            <!-- Assignment Progress -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-400">Assignment Progress</span>
                                    <span class="text-gray-400"><?php echo e(number_format($percentAssigned, 1)); ?>%</span>
                                </div>
                                
                                <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-purple-500 to-emerald-500 rounded-full transition-all" 
                                        style="width: <?php echo e(min($percentAssigned, 100)); ?>%"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-diagram-3 text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Events Yet</h3>
                    <p class="text-gray-400 mb-4">Create an event to start managing seating.</p>
                    <a href="<?php echo e(route('events.create')); ?>" class="inline-block px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition-colors">
                        Create Event
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/planner/seating.blade.php ENDPATH**/ ?>