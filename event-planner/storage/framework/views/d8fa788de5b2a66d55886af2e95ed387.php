

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Vendor Portal</p>
        <h1 class="text-3xl font-semibold text-white">Messages</h1>
        <p class="text-sm text-gray-400">Communication with event planners</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-5xl mx-auto space-y-6">
        <?php if($messages->isNotEmpty()): ?>
            <div class="space-y-4">
                <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden hover:border-gray-700 transition-colors">
                        <div class="p-6">
                            <!-- Header -->
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <div class="flex items-start gap-4 flex-1">
                                    <!-- Icon -->
                                    <div class="w-12 h-12 bg-gradient-to-br from-sky-500/20 to-purple-500/20 rounded-xl flex items-center justify-center flex-shrink-0 border border-sky-500/20">
                                        <?php if($message->type === 'announcement'): ?>
                                            <i class="bi bi-megaphone text-xl text-sky-400"></i>
                                        <?php elseif($message->type === 'reminder'): ?>
                                            <i class="bi bi-bell text-xl text-amber-400"></i>
                                        <?php elseif($message->type === 'update'): ?>
                                            <i class="bi bi-info-circle text-xl text-purple-400"></i>
                                        <?php else: ?>
                                            <i class="bi bi-chat-dots text-xl text-emerald-400"></i>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-base font-semibold text-white mb-2"><?php echo e($message->subject); ?></h3>
                                        <p class="text-sm text-gray-300 leading-relaxed mb-3"><?php echo e($message->message); ?></p>

                                        <div class="flex items-center gap-4 text-xs text-gray-500">
                                            <span>
                                                <i class="bi bi-calendar-event mr-1"></i>
                                                <?php echo e($message->event->name); ?>

                                            </span>
                                            <span>•</span>
                                            <span>
                                                <i class="bi bi-clock mr-1"></i>
                                                <?php echo e(\Carbon\Carbon::parse($message->created_at)->diffForHumans()); ?>

                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Type Badge -->
                                <div>
                                    <?php if($message->type === 'announcement'): ?>
                                        <span class="px-3 py-1 bg-sky-500/10 text-sky-400 text-xs font-medium rounded-full border border-sky-500/20">
                                            Announcement
                                        </span>
                                    <?php elseif($message->type === 'reminder'): ?>
                                        <span class="px-3 py-1 bg-amber-500/10 text-amber-400 text-xs font-medium rounded-full border border-amber-500/20">
                                            Reminder
                                        </span>
                                    <?php elseif($message->type === 'update'): ?>
                                        <span class="px-3 py-1 bg-purple-500/10 text-purple-400 text-xs font-medium rounded-full border border-purple-500/20">
                                            Update
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 text-xs font-medium rounded-full border border-emerald-500/20">
                                            Message
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Event Details if available -->
                            <?php if($message->event): ?>
                                <div class="mt-4 p-4 bg-gray-800/50 rounded-xl">
                                    <div class="flex flex-wrap items-center gap-4 text-sm">
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <i class="bi bi-calendar3 text-sky-400"></i>
                                            <span><?php echo e(\Carbon\Carbon::parse($message->event->event_date)->format('M j, Y')); ?></span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <i class="bi bi-clock text-sky-400"></i>
                                            <span><?php echo e(\Carbon\Carbon::parse($message->event->event_time)->format('h:i A')); ?></span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <i class="bi bi-geo-alt text-emerald-400"></i>
                                            <span><?php echo e($message->event->location ?? 'TBA'); ?></span>
                                        </div>
                                    </div>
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
                        <i class="bi bi-chat-dots text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Messages</h3>
                    <p class="text-gray-400">You don't have any messages from event planners yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendor/messages.blade.php ENDPATH**/ ?>