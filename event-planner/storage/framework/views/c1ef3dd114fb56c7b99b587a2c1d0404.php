

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Guest Portal</p>
        <h1 class="text-3xl font-semibold text-white">My Seating</h1>
        <p class="text-sm text-gray-400">View your assigned seating arrangements</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-5xl mx-auto space-y-6">
        <?php if($guestSeating->isNotEmpty()): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php $__currentLoopData = $guestSeating; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $event = $guest->event;
                        $tableGuest = $guest->tableGuest ?? null;
                        $table = $tableGuest->table ?? null;
                    ?>
                    
                    <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                        <!-- Event Header -->
                        <div class="bg-gradient-to-br from-purple-600/20 to-pink-600/20 border-b border-gray-800 p-5">
                            <h3 class="text-lg font-bold text-white mb-1"><?php echo e($event->name); ?></h3>
                            <p class="text-sm text-gray-300">
                                <i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M j, Y')); ?>

                            </p>
                        </div>

                        <!-- Seating Info -->
                        <div class="p-6">
                            <?php if($table): ?>
                                <!-- Table Assignment -->
                                <div class="mb-6">
                                    <div class="flex items-center justify-center mb-4">
                                        <div class="relative">
                                            <div class="w-32 h-32 bg-gradient-to-br from-emerald-500/20 to-sky-500/20 rounded-full flex items-center justify-center border-4 border-emerald-500/30">
                                                <div class="text-center">
                                                    <p class="text-xs text-gray-400 uppercase tracking-wider">Table</p>
                                                    <p class="text-4xl font-bold text-white"><?php echo e($table->table_number); ?></p>
                                                </div>
                                            </div>
                                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center">
                                                <i class="bi bi-check-lg text-white"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Table Details -->
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between p-3 bg-gray-800/50 rounded-xl">
                                            <span class="text-sm text-gray-400">Table Name</span>
                                            <span class="text-sm font-medium text-white"><?php echo e($table->name ?? 'Table ' . $table->table_number); ?></span>
                                        </div>

                                        <div class="flex items-center justify-between p-3 bg-gray-800/50 rounded-xl">
                                            <span class="text-sm text-gray-400">Capacity</span>
                                            <span class="text-sm font-medium text-white"><?php echo e($table->capacity); ?> seats</span>
                                        </div>

                                        <?php if($table->location): ?>
                                            <div class="flex items-center justify-between p-3 bg-gray-800/50 rounded-xl">
                                                <span class="text-sm text-gray-400">Location</span>
                                                <span class="text-sm font-medium text-white"><?php echo e($table->location); ?></span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if($table->notes): ?>
                                            <div class="p-3 bg-gray-800/50 rounded-xl">
                                                <p class="text-xs text-gray-500 mb-1">Notes</p>
                                                <p class="text-sm text-gray-300"><?php echo e($table->notes); ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Guest Info -->
                                <div class="pt-4 border-t border-gray-800">
                                    <div class="flex items-center gap-3 p-4 bg-sky-500/10 rounded-xl border border-sky-500/20">
                                        <div class="w-10 h-10 bg-sky-500/20 rounded-full flex items-center justify-center">
                                            <i class="bi bi-person-check text-sky-400"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-white"><?php echo e($guest->name); ?></p>
                                            <p class="text-xs text-gray-400"><?php echo e($guest->email); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- No Seating Assignment -->
                                <div class="text-center py-8">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-amber-500/10 rounded-full mb-4">
                                        <i class="bi bi-hourglass-split text-3xl text-amber-400"></i>
                                    </div>
                                    <h4 class="text-base font-semibold text-white mb-2">Seating Not Assigned Yet</h4>
                                    <p class="text-sm text-gray-400">Your table will be assigned closer to the event date.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-diagram-3 text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Seating Information</h3>
                    <p class="text-gray-400">You don't have any seating assignments at the moment.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/guest/seating.blade.php ENDPATH**/ ?>