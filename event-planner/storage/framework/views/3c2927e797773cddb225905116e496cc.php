

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">System Reports</h1>
        <p class="text-sm text-gray-400">Platform analytics and insights</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Overview Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
                        <p class="text-sm text-gray-400">Total Users</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalUsers); ?></p>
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
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalVendors); ?></p>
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
                        <p class="text-2xl font-bold text-white mt-2">₹<?php echo e(number_format($totalBudget / 1000, 0)); ?>k</p>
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
                    <?php $__currentLoopData = $monthlyEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monthData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-400"><?php echo e($monthData['month']); ?></span>
                                <span class="text-sm font-medium text-white"><?php echo e($monthData['events']); ?> events</span>
                            </div>
                            <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-sky-500 to-emerald-500 rounded-full" 
                                    style="width: <?php echo e($totalEvents > 0 ? ($monthData['events'] / $totalEvents) * 100 : 0); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Event Types Breakdown -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <h3 class="text-lg font-semibold text-white mb-6">Event Types</h3>
                <div class="space-y-4">
                    <?php $__currentLoopData = $eventTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $percentage = $totalEvents > 0 ? ($type->count / $totalEvents) * 100 : 0;
                            $colors = [
                                'wedding' => 'from-pink-500 to-rose-500',
                                'corporate' => 'from-blue-500 to-cyan-500',
                                'birthday' => 'from-purple-500 to-fuchsia-500',
                                'conference' => 'from-emerald-500 to-teal-500',
                            ];
                            $gradient = $colors[$type->type] ?? 'from-sky-500 to-indigo-500';
                        ?>
                        
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm text-gray-400 capitalize"><?php echo e($type->type ?? 'Other'); ?></span>
                                <span class="text-sm font-medium text-white"><?php echo e($type->count); ?> (<?php echo e(number_format($percentage, 1)); ?>%)</span>
                            </div>
                            <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                <div class="h-full bg-gradient-to-r <?php echo e($gradient); ?> rounded-full" 
                                    style="width: <?php echo e($percentage); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
            <h3 class="text-lg font-semibold text-white mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="<?php echo e(route('admin.users')); ?>" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-people text-2xl text-sky-400 mb-2"></i>
                    <p class="text-sm text-white">View Users</p>
                </a>
                <a href="<?php echo e(route('admin.events')); ?>" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-calendar-event text-2xl text-emerald-400 mb-2"></i>
                    <p class="text-sm text-white">View Events</p>
                </a>
                <a href="<?php echo e(route('admin.vendors.index')); ?>" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-building text-2xl text-purple-400 mb-2"></i>
                    <p class="text-sm text-white">View Vendors</p>
                </a>
                <a href="<?php echo e(route('admin.activity-logs')); ?>" class="p-4 bg-gray-800/50 hover:bg-gray-800 rounded-xl text-center transition-colors">
                    <i class="bi bi-clock-history text-2xl text-amber-400 mb-2"></i>
                    <p class="text-sm text-white">Activity Logs</p>
                </a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/reports.blade.php ENDPATH**/ ?>