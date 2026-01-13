

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Guest Portal</p>
        <h1 class="text-3xl font-semibold text-white">Notifications</h1>
        <p class="text-sm text-gray-400">Stay updated with event announcements and messages</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-4xl mx-auto space-y-6">
        <?php if($notifications->isNotEmpty()): ?>
            <div class="space-y-4">
                <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $event = $notification->event;
                        $isRead = false; // In a real app, track read status
                    ?>
                    
                    <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden hover:border-gray-700 transition-colors">
                        <div class="p-6">
                            <!-- Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-start gap-4 flex-1">
                                    <!-- Icon -->
                                    <div class="w-12 h-12 bg-gradient-to-br from-sky-500/20 to-emerald-500/20 rounded-xl flex items-center justify-center flex-shrink-0 border border-sky-500/20">
                                        <?php if($notification->type === 'announcement'): ?>
                                            <i class="bi bi-megaphone text-xl text-sky-400"></i>
                                        <?php elseif($notification->type === 'reminder'): ?>
                                            <i class="bi bi-bell text-xl text-amber-400"></i>
                                        <?php elseif($notification->type === 'update'): ?>
                                            <i class="bi bi-info-circle text-xl text-purple-400"></i>
                                        <?php else: ?>
                                            <i class="bi bi-envelope text-xl text-gray-400"></i>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-2">
                                            <h3 class="text-base font-semibold text-white"><?php echo e($notification->subject); ?></h3>
                                            <?php if(!$isRead): ?>
                                                <span class="w-2 h-2 bg-sky-500 rounded-full"></span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <p class="text-sm text-gray-300 mb-3 leading-relaxed"><?php echo e($notification->message); ?></p>

                                        <div class="flex items-center gap-4 text-xs text-gray-500">
                                            <span>
                                                <i class="bi bi-calendar-event mr-1"></i>
                                                <?php echo e($event->name); ?>

                                            </span>
                                            <span>•</span>
                                            <span>
                                                <i class="bi bi-clock mr-1"></i>
                                                <?php echo e(\Carbon\Carbon::parse($notification->created_at)->diffForHumans()); ?>

                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Type Badge -->
                                <div>
                                    <?php if($notification->type === 'announcement'): ?>
                                        <span class="px-3 py-1 bg-sky-500/10 text-sky-400 text-xs font-medium rounded-full border border-sky-500/20">
                                            Announcement
                                        </span>
                                    <?php elseif($notification->type === 'reminder'): ?>
                                        <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full border border-amber-500/20">
                                            Reminder
                                        </span>
                                    <?php elseif($notification->type === 'update'): ?>
                                        <span class="px-3 py-1 bg-purple-500/10 text-purple-400 text-xs font-medium rounded-full border border-purple-500/20">
                                            Update
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 bg-gray-700/50 text-gray-400 text-xs font-medium rounded-full border border-gray-700">
                                            Message
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Event Details if needed -->
                            <?php if($notification->type === 'reminder'): ?>
                                <div class="mt-4 p-4 bg-amber-500/5 rounded-xl border border-amber-500/20">
                                    <div class="flex items-center gap-4 text-sm">
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <i class="bi bi-calendar3 text-amber-400"></i>
                                            <span><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('F j, Y')); ?></span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <i class="bi bi-clock text-amber-400"></i>
                                            <span><?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?></span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <i class="bi bi-geo-alt text-amber-400"></i>
                                            <span><?php echo e($event->location ?? 'TBA'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Load More (if needed) -->
            <?php if($notifications->count() >= 20): ?>
                <div class="text-center">
                    <button class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-white rounded-xl transition-colors">
                        Load More Notifications
                    </button>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-bell-slash text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Notifications</h3>
                    <p class="text-gray-400">You're all caught up! No new notifications at the moment.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/guest/notifications.blade.php ENDPATH**/ ?>