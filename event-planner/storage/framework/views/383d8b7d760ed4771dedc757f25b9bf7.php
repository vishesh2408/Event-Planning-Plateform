

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">Vendor Management</h1>
        <p class="text-sm text-gray-400">Manage vendor secrets and access</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Tab Navigation -->
        <div class="flex gap-2 border-b border-gray-800">
            <a href="<?php echo e(route('admin.vendors.index')); ?>" class="px-4 py-3 text-sm font-medium border-b-2 border-sky-500 text-sky-400">
                Vendors
            </a>
            <a href="<?php echo e(route('admin.activity-logs')); ?>" class="px-4 py-3 text-sm font-medium text-gray-400 hover:text-white transition-colors">
                Activity Logs
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="rounded-lg border border-emerald-800 bg-emerald-900/20 p-4">
                <div class="flex items-center gap-3">
                    <i class="bi bi-check-circle text-emerald-400 text-xl"></i>
                    <p class="text-sm text-emerald-300"><?php echo e(session('success')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Vendors Table -->
        <?php if($vendors->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">All Vendors</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Service</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Cost</th>
                                <th class="px-6 py-4 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-medium text-white"><?php echo e($vendor->name); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300"><?php echo e($vendor->service_type); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300"><?php echo e($vendor->phone); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-medium text-emerald-400">₹<?php echo e(number_format($vendor->cost ?? 0, 2)); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="<?php echo e(route('admin.vendors.secret.show', $vendor)); ?>" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                View Secret
                                            </a>
                                            <form class="rotate-form" action="<?php echo e(route('admin.vendors.secret.rotate', $vendor)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <button type="button" class="rotate-btn px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                    Rotate
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-building text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Vendors Found</h3>
                    <p class="text-gray-400">No vendors registered on the platform yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('.rotate-btn').forEach(function(btn){
        btn.addEventListener('click', function(e){
            if(!confirm('Rotate vendor secret? This will invalidate the existing secret. Continue?')) return;
            const form = e.target.closest('form');
            if(!form) return;
            let input = form.querySelector('input[name="confirmed"]');
            if(!input){ input = document.createElement('input'); input.type = 'hidden'; input.name = 'confirmed'; input.value = '1'; form.appendChild(input); }
            form.submit();
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/vendors/index.blade.php ENDPATH**/ ?>