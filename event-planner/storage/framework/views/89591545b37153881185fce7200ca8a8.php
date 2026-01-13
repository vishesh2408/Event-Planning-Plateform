

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-emerald-400">Planner Dashboard</p>
        <h1 class="text-3xl font-semibold text-white">Timeline Overview</h1>
        <p class="text-sm text-gray-400">Manage event timelines and milestones</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Timeline Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Milestones</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalTimelines); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-amber-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-list-task text-3xl text-amber-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Upcoming</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-2"><?php echo e($upcomingMilestones->count()); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-calendar-check text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Milestones -->
        <?php if($upcomingMilestones->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">Upcoming Milestones</h3>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $upcomingMilestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $daysUntil = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($milestone->scheduled_date), false);
                        ?>
                        
                        <div class="p-5 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start gap-4">
                                <!-- Date Badge -->
                                <div class="w-16 h-16 bg-gradient-to-br <?php echo e($daysUntil <= 7 ? 'from-red-500/20 to-orange-500/20 border-red-500/30' : 'from-sky-500/20 to-purple-500/20 border-sky-500/30'); ?> rounded-xl flex flex-col items-center justify-center border flex-shrink-0">
                                    <span class="text-xs text-gray-400"><?php echo e(\Carbon\Carbon::parse($milestone->scheduled_date)->format('M')); ?></span>
                                    <span class="text-xl font-bold text-white"><?php echo e(\Carbon\Carbon::parse($milestone->scheduled_date)->format('d')); ?></span>
                                </div>

                                <!-- Milestone Info -->
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-base font-medium text-white mb-1"><?php echo e($milestone->title); ?></h4>
                                    <p class="text-sm text-gray-400 mb-2"><?php echo e($milestone->description); ?></p>
                                    
                                    <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500">
                                        <span><i class="bi bi-calendar-event mr-1"></i><?php echo e($milestone->event->name); ?></span>
                                        <span><i class="bi bi-clock mr-1"></i>
                                            <?php if($daysUntil < 0): ?>
                                                Overdue
                                            <?php elseif($daysUntil == 0): ?>
                                                Today
                                            <?php elseif($daysUntil == 1): ?>
                                                Tomorrow
                                            <?php else: ?>
                                                In <?php echo e($daysUntil); ?> days
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <?php if($daysUntil <= 7): ?>
                                    <span class="px-3 py-1 bg-red-500/10 text-red-400 text-xs font-medium rounded-full border border-red-500/20">
                                        Urgent
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-sky-500/10 text-sky-400 text-xs font-medium rounded-full border border-sky-500/20">
                                        Scheduled
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Events Timeline Breakdown -->
        <?php if($myEvents->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Event Timelines</h3>
                    <a href="<?php echo e(route('events.index')); ?>" class="text-sm text-emerald-400 hover:text-emerald-300">
                        View All Events →
                    </a>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $myEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $eventMilestones = $event->timelines->count();
                            $completedMilestones = $event->timelines->where('status', 'completed')->count();
                            $percentComplete = $eventMilestones > 0 ? ($completedMilestones / $eventMilestones) * 100 : 0;
                        ?>
                        
                        <div class="p-6 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start justify-between gap-6 mb-4">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-base font-medium text-white mb-1"><?php echo e($event->name); ?></h4>
                                    <p class="text-sm text-gray-400">
                                        <i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M j, Y')); ?>

                                    </p>
                                </div>
                                <a href="<?php echo e(route('timelines.index', $event->id)); ?>" 
                                    class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    Manage Timeline
                                </a>
                            </div>

                            <!-- Progress -->
                            <?php if($eventMilestones > 0): ?>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-400"><?php echo e($completedMilestones); ?> of <?php echo e($eventMilestones); ?> milestones completed</span>
                                        <span class="text-gray-400"><?php echo e(number_format($percentComplete, 0)); ?>%</span>
                                    </div>
                                    
                                    <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-amber-500 to-emerald-500 rounded-full transition-all" 
                                            style="width: <?php echo e($percentComplete); ?>%"></div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-sm text-gray-500">No milestones added yet</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-clock-history text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Events Yet</h3>
                    <p class="text-gray-400 mb-4">Create an event to start managing timelines.</p>
                    <a href="<?php echo e(route('events.create')); ?>" class="inline-block px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition-colors">
                        Create Event
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/planner/timelines.blade.php ENDPATH**/ ?>