

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Vendor Portal</p>
        <h1 class="text-3xl font-semibold text-white">My Events</h1>
        <p class="text-sm text-gray-400">View and manage your assigned events</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <?php if($vendorEvents->isNotEmpty()): ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <?php $__currentLoopData = $vendorEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden hover:border-gray-700 transition-colors">
                        <!-- Event Header -->
                        <div class="bg-gradient-to-r from-sky-600/20 to-purple-600/20 border-b border-gray-800 p-5">
                            <h3 class="text-xl font-bold text-white mb-2"><?php echo e($event->name); ?></h3>
                            <p class="text-sm text-gray-300"><?php echo e($event->type ?? 'Event'); ?></p>
                        </div>

                        <!-- Event Details -->
                        <div class="p-5 space-y-4">
                            <!-- Date & Time -->
                            <div class="flex items-center gap-3 p-3 bg-gray-800/50 rounded-xl">
                                <div class="w-10 h-10 bg-sky-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-calendar3 text-sky-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-gray-500">Date & Time</p>
                                    <p class="text-sm text-white font-medium"><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M j, Y')); ?> at <?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?></p>
                                </div>
                            </div>

                            <!-- Location -->
                            <div class="flex items-center gap-3 p-3 bg-gray-800/50 rounded-xl">
                                <div class="w-10 h-10 bg-emerald-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-geo-alt text-emerald-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-gray-500">Location</p>
                                    <p class="text-sm text-white font-medium truncate"><?php echo e($event->location ?? 'TBA'); ?></p>
                                </div>
                            </div>

                            <!-- Event Planner -->
                            <div class="flex items-center gap-3 p-3 bg-gray-800/50 rounded-xl">
                                <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-person text-purple-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-gray-500">Event Planner</p>
                                    <p class="text-sm text-white font-medium"><?php echo e($event->user->name ?? 'N/A'); ?></p>
                                </div>
                            </div>

                            <!-- Budget -->
                            <?php if($event->budget): ?>
                                <div class="flex items-center gap-3 p-3 bg-gray-800/50 rounded-xl">
                                    <div class="w-10 h-10 bg-amber-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="bi bi-currency-rupee text-amber-400"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs text-gray-500">Event Budget</p>
                                        <p class="text-sm text-white font-medium">₹<?php echo e(number_format($event->budget)); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Actions -->
                            <div class="flex gap-2 pt-2">
                                <a href="<?php echo e(route('vendor.uploads')); ?>" class="flex-1 px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                                    <i class="bi bi-upload mr-1"></i>Upload Files
                                </a>
                                <a href="<?php echo e(route('vendor.messages')); ?>" class="flex-1 px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                                    <i class="bi bi-chat-dots mr-1"></i>Message
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-calendar-event text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Events Assigned</h3>
                    <p class="text-gray-400">You haven't been assigned to any events yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendor/events.blade.php ENDPATH**/ ?>