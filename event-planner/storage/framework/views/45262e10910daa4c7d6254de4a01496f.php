

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Guest</p>
        <h1 class="text-3xl font-semibold text-white">Welcome, <?php echo e(auth()->user()->name); ?></h1>
        <p class="text-sm text-gray-400">View your event invitations and manage RSVPs</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-2xl font-bold text-white"><?php echo e(($guestInvites ?? collect())->count()); ?></div>
                        <div class="text-sm text-gray-400 mt-1">Total Invitations</div>
                    </div>
                    <div class="text-sky-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-2xl font-bold text-emerald-400"><?php echo e(($guestInvites ?? collect())->where('rsvp_status', 'confirmed')->count()); ?></div>
                        <div class="text-sm text-gray-400 mt-1">Confirmed</div>
                    </div>
                    <div class="text-emerald-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900/70 border border-gray-800 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-2xl font-bold text-orange-400"><?php echo e(($guestInvites ?? collect())->where('rsvp_status', 'pending')->count()); ?></div>
                        <div class="text-sm text-gray-400 mt-1">Pending</div>
                    </div>
                    <div class="text-orange-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        
        <section class="bg-gray-900/70 border border-gray-800 rounded-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-white">Your Invitations</h2>
                    <p class="text-sm text-gray-400 mt-1">Events you're invited to attend</p>
                </div>
            </div>

            <?php if(!empty($guestInvites) && $guestInvites->count() > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php $__currentLoopData = $guestInvites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-gray-800/50 border border-gray-700 rounded-lg p-5 hover:border-emerald-500/50 transition">
                            
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-white"><?php echo e($invite->event->title ?? $invite->event->name ?? 'Event'); ?></h3>
                                    <p class="text-sm text-gray-400 mt-1">Invited as: <?php echo e($invite->name); ?></p>
                                </div>
                                <?php if($invite->rsvp_status === 'confirmed'): ?>
                                    <span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 text-xs font-medium rounded-full">Confirmed</span>
                                <?php elseif($invite->rsvp_status === 'declined'): ?>
                                    <span class="px-3 py-1 bg-red-500/20 text-red-400 text-xs font-medium rounded-full">Declined</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-orange-500/20 text-orange-400 text-xs font-medium rounded-full">Pending</span>
                                <?php endif; ?>
                            </div>

                            
                            <div class="space-y-2 mb-4">
                                <?php if($invite->event->event_date): ?>
                                    <div class="flex items-center text-sm text-gray-300">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <?php echo e(\Carbon\Carbon::parse($invite->event->event_date)->format('F j, Y')); ?>

                                    </div>
                                <?php endif; ?>
                                <?php if($invite->event->location): ?>
                                    <div class="flex items-center text-sm text-gray-300">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <?php echo e($invite->event->location); ?>

                                    </div>
                                <?php endif; ?>
                                <div class="flex items-center text-sm text-gray-400">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Invited <?php echo e(optional($invite->created_at)->diffForHumans() ?? 'recently'); ?>

                                </div>
                            </div>

                            
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('rsvp.show', $invite->token)); ?>" class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Respond
                                </a>
                                <?php if($invite->event): ?>
                                    <a href="<?php echo e(route('events.show', $invite->event->id)); ?>" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white text-sm font-semibold rounded-lg transition">
                                        Details
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-400 mb-2">No invitations found</h3>
                    <p class="text-sm text-gray-500">You don't have any event invitations for <?php echo e(auth()->user()->email); ?></p>
                </div>
            <?php endif; ?>
        </section>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/guest/dashboard.blade.php ENDPATH**/ ?>