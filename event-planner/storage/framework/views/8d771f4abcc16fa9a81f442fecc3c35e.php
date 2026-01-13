

<?php $__env->startSection('header'); ?>
    <div class="space-y-1 px-4 sm:px-0">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-2xl sm:text-3xl font-semibold text-white">Events Management</h1>
        <p class="text-sm text-gray-400">Monitor all platform events</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Event Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Events</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalEvents); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-calendar-event text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Upcoming</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-2"><?php echo e($upcomingEvents); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-calendar-check text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Past</p>
                        <p class="text-3xl font-bold text-gray-400 mt-2"><?php echo e($pastEvents); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-gray-700/50 rounded-xl flex items-center justify-center">
                        <i class="bi bi-calendar-x text-3xl text-gray-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events List -->
        <?php if($events->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">All Events</h3>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isFuture = \Carbon\Carbon::parse($event->event_date)->isFuture();
                        ?>
                        
                        <div class="p-4 sm:p-6 hover:bg-gray-800/30 transition-colors">
                            <div class="flex flex-col lg:flex-row items-start justify-between gap-4">
                                <div class="flex-1 min-w-0 w-full">
                                    <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-2">
                                        <h4 class="text-sm sm:text-base font-medium text-white break-words"><?php echo e($event->name); ?></h4>
                                        <?php if($isFuture): ?>
                                            <span class="px-2.5 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full">Upcoming</span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-1 bg-gray-600/20 text-gray-400 text-xs font-medium rounded-full">Past</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex flex-wrap gap-3 sm:gap-4 text-xs sm:text-sm text-gray-400 mb-3">
                                        <span><i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M j, Y')); ?></span>
                                        <span><i class="bi bi-clock mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?></span>
                                        <span><i class="bi bi-geo-alt mr-1"></i><?php echo e($event->location ?? 'TBA'); ?></span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                            <?php echo e(strtoupper(substr($event->user->name ?? 'N', 0, 1))); ?>

                                        </div>
                                        <span class="text-sm text-gray-400">By <?php echo e($event->user->name ?? 'Unknown'); ?></span>
                                    </div>
                                </div>

                                <!-- Event Stats -->
                                <div class="flex gap-6">
                                    <div class="text-center">
                                        <p class="text-lg font-bold text-sky-400"><?php echo e($event->guests->count()); ?></p>
                                        <p class="text-xs text-gray-500">Guests</p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-lg font-bold text-emerald-400">₹<?php echo e(number_format($event->budget / 1000, 0)); ?>k</p>
                                        <p class="text-xs text-gray-500">Budget</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-calendar-event text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Events Found</h3>
                    <p class="text-gray-400">No events have been created on the platform yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/events.blade.php ENDPATH**/ ?>