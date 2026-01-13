

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Guest Portal</p>
        <h1 class="text-3xl font-semibold text-white">RSVP Management</h1>
        <p class="text-sm text-gray-400">Respond to your event invitations</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-4xl mx-auto space-y-6">
        <?php if(session('success')): ?>
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4">
                <div class="flex items-center gap-3">
                    <i class="bi bi-check-circle-fill text-emerald-400 text-xl"></i>
                    <p class="text-emerald-400"><?php echo e(session('success')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
                <div class="flex items-center gap-3">
                    <i class="bi bi-exclamation-circle-fill text-red-400 text-xl"></i>
                    <p class="text-red-400"><?php echo e(session('error')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if($guestInvites->isNotEmpty()): ?>
            <div class="space-y-4">
                <?php $__currentLoopData = $guestInvites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guestInvite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $event = $guestInvite->event;
                        $rsvp = $guestInvite->rsvp;
                        $currentStatus = $rsvp->status ?? 'pending';
                    ?>
                    
                    <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                        <!-- Event Info -->
                        <div class="p-6 border-b border-gray-800">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-white mb-1"><?php echo e($event->name); ?></h3>
                                    <div class="flex flex-wrap gap-4 text-sm text-gray-400">
                                        <span><i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M j, Y')); ?></span>
                                        <span><i class="bi bi-clock mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?></span>
                                        <span><i class="bi bi-geo-alt mr-1"></i><?php echo e($event->location ?? 'TBA'); ?></span>
                                    </div>
                                </div>
                                <?php if($currentStatus === 'confirmed'): ?>
                                    <span class="px-3 py-1.5 bg-emerald-500/20 text-emerald-400 text-xs font-medium rounded-full">
                                        <i class="bi bi-check-circle-fill mr-1"></i> Confirmed
                                    </span>
                                <?php elseif($currentStatus === 'declined'): ?>
                                    <span class="px-3 py-1.5 bg-red-500/20 text-red-400 text-xs font-medium rounded-full">
                                        <i class="bi bi-x-circle-fill mr-1"></i> Declined
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1.5 bg-amber-500/20 text-amber-400 text-xs font-medium rounded-full">
                                        <i class="bi bi-clock-fill mr-1"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- RSVP Form -->
                            <form action="<?php echo e(route('guest.rsvp.update', $guestInvite->id)); ?>" method="POST" class="space-y-4">
                                <?php echo csrf_field(); ?>
                                
                                <!-- Status Selection -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-3">Your Response</label>
                                    <div class="grid grid-cols-3 gap-3">
                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="status" value="confirmed" <?php echo e($currentStatus === 'confirmed' ? 'checked' : ''); ?> 
                                                class="peer sr-only">
                                            <div class="p-4 border-2 border-gray-700 rounded-xl text-center transition-all peer-checked:border-emerald-500 peer-checked:bg-emerald-500/10 hover:border-gray-600">
                                                <i class="bi bi-check-circle text-2xl mb-2 text-gray-400 peer-checked:text-emerald-400"></i>
                                                <p class="text-sm font-medium text-gray-300 peer-checked:text-emerald-400">Accept</p>
                                            </div>
                                        </label>

                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="status" value="declined" <?php echo e($currentStatus === 'declined' ? 'checked' : ''); ?>

                                                class="peer sr-only">
                                            <div class="p-4 border-2 border-gray-700 rounded-xl text-center transition-all peer-checked:border-red-500 peer-checked:bg-red-500/10 hover:border-gray-600">
                                                <i class="bi bi-x-circle text-2xl mb-2 text-gray-400 peer-checked:text-red-400"></i>
                                                <p class="text-sm font-medium text-gray-300 peer-checked:text-red-400">Decline</p>
                                            </div>
                                        </label>

                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="status" value="pending" <?php echo e($currentStatus === 'pending' ? 'checked' : ''); ?>

                                                class="peer sr-only">
                                            <div class="p-4 border-2 border-gray-700 rounded-xl text-center transition-all peer-checked:border-amber-500 peer-checked:bg-amber-500/10 hover:border-gray-600">
                                                <i class="bi bi-clock text-2xl mb-2 text-gray-400 peer-checked:text-amber-400"></i>
                                                <p class="text-sm font-medium text-gray-300 peer-checked:text-amber-400">Maybe</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Optional Message -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Message (Optional)</label>
                                    <textarea name="message" rows="3" 
                                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-gray-200 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-sky-500"
                                        placeholder="Add a message to the event planner..."><?php echo e($rsvp->response_message ?? ''); ?></textarea>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="w-full px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white font-medium rounded-xl transition-colors">
                                    <i class="bi bi-check-lg mr-2"></i>Update RSVP
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-envelope-check text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Pending RSVPs</h3>
                    <p class="text-gray-400">You don't have any event invitations to respond to.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/guest/rsvp.blade.php ENDPATH**/ ?>