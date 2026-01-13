

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">Activity Logs</h1>
        <p class="text-sm text-gray-400">Monitor system activity and user actions</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Tab Navigation -->
        <div class="flex gap-2 border-b border-gray-800">
            <a href="<?php echo e(route('admin.vendors.index')); ?>" class="px-4 py-3 text-sm font-medium text-gray-400 hover:text-white transition-colors">
                Vendors
            </a>
            <a href="<?php echo e(route('admin.activity-logs')); ?>" class="px-4 py-3 text-sm font-medium border-b-2 border-sky-500 text-sky-400">
                Activity Logs
            </a>
        </div>

        <!-- Activity Logs Table -->
        <?php if($logs->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">System Activity</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Time</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Action</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Subject</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300"><?php echo e($log->created_at->format('M j, Y')); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo e($log->created_at->format('h:i A')); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-medium text-white"><?php echo e(optional($log->user)->name ?? 'System'); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 bg-sky-500/10 text-sky-400 text-xs font-medium rounded-full">
                                            <?php echo e($log->action); ?>

                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300">
                                            <?php echo e($log->subject_type ? class_basename($log->subject_type) . ' #' . $log->subject_id : '-'); ?>

                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if($log->data): ?>
                                            <div class="max-w-md">
                                                <pre class="text-xs text-gray-400 whitespace-pre-wrap font-mono"><?php echo e(json_encode($log->data, JSON_PRETTY_PRINT)); ?></pre>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-sm text-gray-500">-</p>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if($logs->hasPages()): ?>
                    <div class="p-6 border-t border-gray-800">
                        <?php echo e($logs->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-clock-history text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Activity Logs</h3>
                    <p class="text-gray-400">No system activity has been logged yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/activity-logs.blade.php ENDPATH**/ ?>