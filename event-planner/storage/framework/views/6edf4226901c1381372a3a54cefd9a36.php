

<?php $__env->startSection('title', 'Messages'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto space-y-6">
    <header class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white">Messages</h1>
            <p class="text-sm text-gray-400">All communications and inbox items.</p>
        </div>
        <div>
            <a href="<?php echo e(route('messages.create')); ?>" class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-sm font-semibold text-white">New Message</a>
        </div>
    </header>

    <section class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
        <?php if($messages->count()): ?>
            <ul class="space-y-4">
                <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex items-start justify-between gap-4 rounded-lg border border-gray-800 p-4">
                        <div>
                            <div class="text-sm text-gray-300 font-medium"><?php echo e($m->subject ?? '(no subject)'); ?></div>
                            <div class="text-xs text-gray-500">From: <?php echo e($m->sender_type); ?> #<?php echo e($m->sender_id); ?> · <?php echo e($m->created_at->diffForHumans()); ?></div>
                            <div class="mt-2 text-sm text-gray-300"><?php echo e(\Illuminate\Support\Str::limit($m->message, 200)); ?></div>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="<?php echo e(route('messages.show', $m)); ?>" class="text-sky-400 hover:underline">Open</a>
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>

            <div class="mt-6">
                <?php echo e($messages->links()); ?>

            </div>
        <?php else: ?>
            <div class="text-center text-gray-400">No messages yet.</div>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/messages/index.blade.php ENDPATH**/ ?>