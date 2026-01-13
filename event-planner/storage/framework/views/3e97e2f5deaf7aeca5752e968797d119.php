

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">Guests Management</h1>
        <p class="text-sm text-gray-400">View and manage all guests</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Guest Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Guests</p>
                        <p class="text-3xl font-bold text-white mt-2"><?php echo e($totalGuests); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-amber-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person text-3xl text-amber-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Invitations</p>
                        <p class="text-3xl font-bold text-sky-400 mt-2"><?php echo e($totalInvitations); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-envelope text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Accepted</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-2"><?php echo e($acceptedCount); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-check-circle text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Pending</p>
                        <p class="text-3xl font-bold text-gray-400 mt-2"><?php echo e($pendingCount); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-gray-700/50 rounded-xl flex items-center justify-center">
                        <i class="bi bi-clock text-3xl text-gray-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guest Users List -->
        <?php if($guestUsers->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">Guest Users</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                    <?php $__currentLoopData = $guestUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded-xl border border-gray-800 bg-gray-800/30 p-4 hover:border-gray-700 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-500 rounded-full flex items-center justify-center text-white text-lg font-bold">
                                    <?php echo e(strtoupper(substr($guest->name, 0, 1))); ?>

                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-white truncate"><?php echo e($guest->name); ?></h4>
                                    <p class="text-xs text-gray-400 truncate"><?php echo e($guest->email); ?></p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="bi bi-calendar3 mr-1"></i>
                                        Joined <?php echo e(\Carbon\Carbon::parse($guest->created_at)->format('M j, Y')); ?>

                                    </p>
                                </div>
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-700 flex items-center justify-between">
                                <span class="text-xs text-gray-400">
                                    <?php echo e($guestRecords->where('user_id', $guest->id)->count()); ?> invitations
                                </span>
                                <a href="<?php echo e(route('admin.users.show', $guest)); ?>" class="text-xs text-sky-400 hover:text-sky-300">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-person text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Guest Users</h3>
                    <p class="text-gray-400">No guest users registered on the platform yet.</p>
                </div>
            </div>
        <?php endif; ?>

        <!-- All Guest Invitations -->
        <?php if($guestRecords->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">All Event Invitations</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Guest</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Event</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">RSVP Status</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Table</th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Invited Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <?php $__currentLoopData = $guestRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guestRecord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-800/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gradient-to-br from-amber-500 to-orange-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                <?php echo e(strtoupper(substr($guestRecord->name, 0, 1))); ?>

                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-white"><?php echo e($guestRecord->name); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300"><?php echo e($guestRecord->event->name ?? 'N/A'); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo e($guestRecord->event ? \Carbon\Carbon::parse($guestRecord->event->event_date)->format('M j, Y') : ''); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-300"><?php echo e($guestRecord->email); ?></p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($guestRecord->rsvp_status === 'accepted'): ?>
                                            <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full">Accepted</span>
                                        <?php elseif($guestRecord->rsvp_status === 'declined'): ?>
                                            <span class="px-3 py-1 bg-red-500/10 text-red-400 text-xs font-medium rounded-full">Declined</span>
                                        <?php elseif($guestRecord->rsvp_status === 'maybe'): ?>
                                            <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full">Maybe</span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 bg-gray-600/20 text-gray-400 text-xs font-medium rounded-full">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if($guestRecord->tableGuest && $guestRecord->tableGuest->table): ?>
                                            <p class="text-sm text-gray-300">
                                                <i class="bi bi-table mr-1"></i>
                                                <?php echo e($guestRecord->tableGuest->table->name); ?>

                                            </p>
                                        <?php else: ?>
                                            <p class="text-sm text-gray-500">Not assigned</p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm text-gray-400"><?php echo e(\Carbon\Carbon::parse($guestRecord->created_at)->format('M j, Y')); ?></p>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/guests.blade.php ENDPATH**/ ?>