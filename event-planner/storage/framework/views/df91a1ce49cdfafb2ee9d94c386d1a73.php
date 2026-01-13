

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Vendor Portal</p>
        <h1 class="text-3xl font-semibold text-white">Tasks</h1>
        <p class="text-sm text-gray-400">Manage your event-related tasks</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Task Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl border border-gray-800 bg-gray-900/70 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Pending</p>
                        <p class="text-3xl font-bold text-amber-400 mt-1"><?php echo e($tasks->where('status', 'pending')->count()); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-clock text-2xl text-amber-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-800 bg-gray-900/70 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">In Progress</p>
                        <p class="text-3xl font-bold text-sky-400 mt-1"><?php echo e($tasks->where('status', 'in_progress')->count()); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-arrow-repeat text-2xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-800 bg-gray-900/70 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Completed</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-1"><?php echo e($tasks->where('status', 'completed')->count()); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-check-circle text-2xl text-emerald-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks List -->
        <?php if($tasks->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">All Tasks</h3>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-5 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start justify-between gap-4">
                                <!-- Task Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h4 class="text-base font-medium text-white"><?php echo e($task->title); ?></h4>
                                        <?php if($task->status === 'pending'): ?>
                                            <span class="px-2.5 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full">Pending</span>
                                        <?php elseif($task->status === 'in_progress'): ?>
                                            <span class="px-2.5 py-1 bg-sky-500/10 text-sky-400 text-xs font-medium rounded-full">In Progress</span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full">Completed</span>
                                        <?php endif; ?>
                                    </div>

                                    <p class="text-sm text-gray-400 mb-3"><?php echo e($task->description); ?></p>

                                    <div class="flex flex-wrap gap-4 text-xs text-gray-500">
                                        <span><i class="bi bi-calendar3 mr-1"></i>Due: <?php echo e(\Carbon\Carbon::parse($task->due_date)->format('M j, Y')); ?></span>
                                        <span><i class="bi bi-building mr-1"></i><?php echo e($task->event->name); ?></span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <?php if($task->status !== 'completed'): ?>
                                        <button class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition-colors">
                                            Update Status
                                        </button>
                                    <?php endif; ?>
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
                        <i class="bi bi-clipboard-check text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Tasks Assigned</h3>
                    <p class="text-gray-400">You don't have any tasks at the moment.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendor/tasks.blade.php ENDPATH**/ ?>