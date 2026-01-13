

<?php $__env->startSection('header'); ?>
    <div class="space-y-1 px-4 sm:px-0">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-2xl sm:text-3xl font-semibold text-white">Planners Management</h1>
        <p class="text-sm text-gray-400">View and manage event planners</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Planner Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Planners</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalPlanners); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-badge text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Events</p>
                        <p class="text-3xl font-bold text-sky-400 mt-2"><?php echo e($totalEvents); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-calendar-event text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Planners List -->
        <?php if($planners->isNotEmpty()): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
                <?php $__currentLoopData = $planners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $planner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden hover:border-gray-700 transition-colors">
                        <!-- Planner Header -->
                        <div class="bg-gradient-to-br from-emerald-600/20 to-sky-600/20 p-6 border-b border-gray-800">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-sky-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                                    <?php echo e(strtoupper(substr($planner->name, 0, 1))); ?>

                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-bold text-white truncate"><?php echo e($planner->name); ?></h3>
                                    <p class="text-sm text-gray-300 truncate"><?php echo e($planner->email); ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Planner Stats -->
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="p-4 bg-gray-800/50 rounded-xl text-center">
                                    <p class="text-2xl font-bold text-emerald-400"><?php echo e($planner->events->count()); ?></p>
                                    <p class="text-xs text-gray-500 mt-1">Events</p>
                                </div>
                                <div class="p-4 bg-gray-800/50 rounded-xl text-center">
                                    <p class="text-2xl font-bold text-sky-400"><?php echo e($planner->events->sum(fn($e) => $e->guests->count())); ?></p>
                                    <p class="text-xs text-gray-500 mt-1">Guests</p>
                                </div>
                            </div>

                            <!-- Member Since -->
                            <div class="pt-4 border-t border-gray-800">
                                <p class="text-xs text-gray-500">Member Since</p>
                                <p class="text-sm text-white font-medium"><?php echo e(\Carbon\Carbon::parse($planner->created_at)->format('M j, Y')); ?></p>
                            </div>

                            <!-- View Details -->
                            <a href="<?php echo e(route('admin.users.show', $planner)); ?>" class="mt-4 w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors inline-flex items-center justify-center">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-person-badge text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Planners Found</h3>
                    <p class="text-gray-400">No event planners registered on the platform yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/planners.blade.php ENDPATH**/ ?>