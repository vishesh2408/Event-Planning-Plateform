

<?php $__env->startSection('title', 'Vendors'); ?>

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Management</p>
        <h1 class="text-3xl font-semibold text-white">Vendors</h1>
        <p class="text-sm text-gray-400">Manage vendors who provide services for events.</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="<?php echo e(route('vendors.index')); ?>" class="flex-1">
            <label for="q" class="sr-only">Search vendors</label>
            <input id="q" name="q" value="<?php echo e(request('q')); ?>" type="search" placeholder="Search by name or service"
                class="block w-full rounded-lg border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50" />
        </form>
        <a href="<?php echo e(route('vendors.create')); ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">Add Vendor</a>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-6 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($vendors->isEmpty()): ?>
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 p-12 text-center shadow-xl shadow-gray-900/40">
            <div class="mx-auto max-w-md space-y-3">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-800">
                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white">No vendors yet.</h3>
                <a href="<?php echo e(route('vendors.create')); ?>" class="mt-4 inline-flex items-center gap-2 rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">Add one</a>
            </div>
        </section>
    <?php else: ?>
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-gray-800">
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-400">
                            <th class="px-6 py-4 font-semibold">Name</th>
                            <th class="px-6 py-4 font-semibold">Service</th>
                            <th class="px-6 py-4 font-semibold">Phone</th>
                            <th class="px-6 py-4 font-semibold text-right">Cost</th>
                            <th class="px-6 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="text-sm text-gray-300 transition hover:bg-gray-800/40">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-white"><?php echo e($vendor->name); ?></p>
                                    <?php if($vendor->email): ?>
                                        <p class="text-xs text-gray-500"><?php echo e($vendor->email); ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-gray-300"><?php echo e($vendor->service_type); ?></td>
                                <td class="px-6 py-4 text-gray-400"><?php echo e($vendor->phone); ?></td>
                                <td class="px-6 py-4 text-right font-medium text-emerald-400">₹<?php echo e(number_format($vendor->cost ?? 0, 2)); ?></td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex gap-3">
                                        <a href="<?php echo e(route('vendors.show', $vendor->id)); ?>" class="text-sky-400 hover:text-sky-300">View</a>
                                        <a href="<?php echo e(route('vendors.edit', $vendor->id)); ?>" class="text-amber-400 hover:text-amber-300">Edit</a>
                                        <form action="<?php echo e(route('vendors.destroy', $vendor->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this vendor?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <?php if($vendors->hasPages()): ?>
                <div class="border-t border-gray-800 px-6 py-4">
                    <?php echo e($vendors->links()); ?>

                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendors/index.blade.php ENDPATH**/ ?>