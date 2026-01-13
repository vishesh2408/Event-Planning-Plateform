

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Vendor Portal</p>
        <h1 class="text-3xl font-semibold text-white">Ratings & Reviews</h1>
        <p class="text-sm text-gray-400">View feedback from event planners</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Overall Rating -->
        <div class="rounded-2xl border border-gray-800 bg-gradient-to-br from-amber-600/10 to-orange-600/10 p-8 shadow-xl shadow-gray-900/40">
            <div class="text-center">
                <p class="text-sm text-gray-400 uppercase tracking-wider mb-2">Overall Rating</p>
                <div class="flex items-center justify-center gap-3 mb-4">
                    <span class="text-6xl font-bold text-white"><?php echo e($avgRating ? number_format($avgRating, 1) : 'N/A'); ?></span>
                    <div class="text-left">
                        <div class="flex items-center gap-1">
                            <?php if($avgRating): ?>
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?php echo e($i <= round($avgRating) ? '-fill text-amber-400' : ' text-gray-600'); ?> text-2xl"></i>
                                <?php endfor; ?>
                            <?php else: ?>
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star text-gray-600 text-2xl"></i>
                                <?php endfor; ?>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-gray-400 mt-1"><?php echo e($ratings->count()); ?> reviews</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ratings Breakdown -->
        <?php if($ratings->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">All Reviews</h3>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $ratings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <!-- Event Info -->
                                <div class="flex-1">
                                    <h4 class="text-base font-medium text-white mb-1"><?php echo e($rating->event->name); ?></h4>
                                    <p class="text-sm text-gray-400">
                                        <i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($rating->event->event_date)->format('M j, Y')); ?>

                                    </p>
                                </div>

                                <!-- Star Rating -->
                                <div class="flex items-center gap-1">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo e($i <= $rating->rating ? '-fill text-amber-400' : ' text-gray-600'); ?> text-lg"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <!-- Review Text -->
                            <?php if($rating->review): ?>
                                <div class="p-4 bg-gray-800/50 rounded-xl">
                                    <p class="text-sm text-gray-300 leading-relaxed"><?php echo e($rating->review); ?></p>
                                </div>
                            <?php endif; ?>

                            <!-- Feedback Categories (if available) -->
                            <?php if($rating->quality_rating || $rating->professionalism_rating || $rating->timeliness_rating): ?>
                                <div class="mt-4 grid grid-cols-3 gap-4">
                                    <?php if($rating->quality_rating): ?>
                                        <div class="text-center p-3 bg-gray-800/30 rounded-lg">
                                            <p class="text-xs text-gray-500 mb-1">Quality</p>
                                            <p class="text-lg font-semibold text-emerald-400"><?php echo e($rating->quality_rating); ?>/5</p>
                                        </div>
                                    <?php endif; ?>
                                    <?php if($rating->professionalism_rating): ?>
                                        <div class="text-center p-3 bg-gray-800/30 rounded-lg">
                                            <p class="text-xs text-gray-500 mb-1">Professional</p>
                                            <p class="text-lg font-semibold text-sky-400"><?php echo e($rating->professionalism_rating); ?>/5</p>
                                        </div>
                                    <?php endif; ?>
                                    <?php if($rating->timeliness_rating): ?>
                                        <div class="text-center p-3 bg-gray-800/30 rounded-lg">
                                            <p class="text-xs text-gray-500 mb-1">Timeliness</p>
                                            <p class="text-lg font-semibold text-purple-400"><?php echo e($rating->timeliness_rating); ?>/5</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Date -->
                            <div class="mt-4 text-xs text-gray-500">
                                <i class="bi bi-clock mr-1"></i>Reviewed <?php echo e(\Carbon\Carbon::parse($rating->created_at)->diffForHumans()); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-star text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Ratings Yet</h3>
                    <p class="text-gray-400">You haven't received any ratings from event planners.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendor/ratings.blade.php ENDPATH**/ ?>