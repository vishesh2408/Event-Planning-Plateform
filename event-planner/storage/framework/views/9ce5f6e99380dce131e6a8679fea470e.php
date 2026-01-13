

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">Users Management</h1>
        <p class="text-sm text-gray-400">Manage all platform users</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- User Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Users</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalUsers); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-people text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Planners</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-2"><?php echo e($planners); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-badge text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Vendors</p>
                        <p class="text-3xl font-bold text-purple-400 mt-2"><?php echo e($vendors); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-purple-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-building text-3xl text-purple-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Guests</p>
                        <p class="text-3xl font-bold text-amber-400 mt-2"><?php echo e($guests); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-amber-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person text-3xl text-amber-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <?php if($users->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">All Users</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Joined</th>
                                <th class="px-6 py-4 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-sky-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold">
                                                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-white"><?php echo e($user->name); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300"><?php echo e($user->email); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($user->role === 'planner'): ?>
                                            <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full">Planner</span>
                                        <?php elseif($user->role === 'vendor'): ?>
                                            <span class="px-3 py-1 bg-purple-500/10 text-purple-400 text-xs font-medium rounded-full">Vendor</span>
                                        <?php elseif($user->role === 'guest'): ?>
                                            <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full">Guest</span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 bg-gray-500/10 text-gray-400 text-xs font-medium rounded-full"><?php echo e(ucfirst($user->role)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-400"><?php echo e(\Carbon\Carbon::parse($user->created_at)->format('M j, Y')); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="text-sky-400 hover:text-sky-300 text-sm font-medium transition-colors">
                                            View Details
                                        </a>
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
                        <i class="bi bi-people text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Users Found</h3>
                    <p class="text-gray-400">No users registered on the platform yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/users.blade.php ENDPATH**/ ?>