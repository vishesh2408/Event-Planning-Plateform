

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Guest Portal</p>
        <h1 class="text-3xl font-semibold text-white">Event Information</h1>
        <p class="text-sm text-gray-400">View detailed information about your invited events</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <?php if($guestInvites->isNotEmpty()): ?>
            <div class="grid grid-cols-1 gap-6">
                <?php $__currentLoopData = $guestInvites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guestInvite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $event = $guestInvite->event;
                        $rsvpStatus = $guestInvite->rsvp->status ?? 'pending';
                    ?>
                    
                    <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                        <!-- Event Header -->
                        <div class="bg-gradient-to-r from-sky-600/20 to-emerald-600/20 border-b border-gray-800 p-6">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-2xl font-bold text-white mb-2"><?php echo e($event->name); ?></h3>
                                    <p class="text-gray-300"><?php echo e($event->type ?? 'Event'); ?></p>
                                </div>
                                <?php if($rsvpStatus === 'confirmed'): ?>
                                    <span class="px-4 py-2 bg-emerald-500/20 text-emerald-400 text-sm font-medium rounded-full border border-emerald-500/30">
                                        <i class="bi bi-check-circle-fill mr-1"></i> Confirmed
                                    </span>
                                <?php elseif($rsvpStatus === 'declined'): ?>
                                    <span class="px-4 py-2 bg-red-500/20 text-red-400 text-sm font-medium rounded-full border border-red-500/30">
                                        <i class="bi bi-x-circle-fill mr-1"></i> Declined
                                    </span>
                                <?php else: ?>
                                    <span class="px-4 py-2 bg-amber-500/20 text-amber-400 text-sm font-medium rounded-full border border-amber-500/30">
                                        <i class="bi bi-clock-fill mr-1"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Event Details Grid -->
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                                <!-- Date & Time -->
                                <div class="space-y-1">
                                    <p class="text-xs text-gray-500 uppercase tracking-wider">Date & Time</p>
                                    <div class="flex items-center gap-2 text-white">
                                        <i class="bi bi-calendar3 text-sky-400"></i>
                                        <span><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('F j, Y')); ?></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-white">
                                        <i class="bi bi-clock text-sky-400"></i>
                                        <span><?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?></span>
                                    </div>
                                </div>

                                <!-- Location -->
                                <div class="space-y-1">
                                    <p class="text-xs text-gray-500 uppercase tracking-wider">Location</p>
                                    <div class="flex items-start gap-2 text-white">
                                        <i class="bi bi-geo-alt text-emerald-400 mt-1"></i>
                                        <span><?php echo e($event->location ?? 'TBA'); ?></span>
                                    </div>
                                </div>

                                <!-- Event Planner -->
                                <div class="space-y-1">
                                    <p class="text-xs text-gray-500 uppercase tracking-wider">Event Planner</p>
                                    <div class="flex items-center gap-2 text-white">
                                        <i class="bi bi-person text-purple-400"></i>
                                        <span><?php echo e($event->user->name ?? 'N/A'); ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <?php if($event->description): ?>
                                <div class="mb-6">
                                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Description</p>
                                    <p class="text-gray-300 leading-relaxed"><?php echo e($event->description); ?></p>
                                </div>
                            <?php endif; ?>

                            <!-- Actions -->
                            <div class="flex gap-3 pt-4 border-t border-gray-800">
                                <a href="<?php echo e(route('guest.rsvp')); ?>" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-medium rounded-lg transition-colors">
                                    <i class="bi bi-reply-fill mr-2"></i>Update RSVP
                                </a>
                                <a href="<?php echo e(route('guest.seating')); ?>" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
                                    <i class="bi bi-diagram-3 mr-2"></i>View Seating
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
                    <h3 class="text-xl font-semibold text-white mb-2">No Event Invitations</h3>
                    <p class="text-gray-400">You don't have any event invitations at the moment.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/guest/events.blade.php ENDPATH**/ ?>