

<?php $__env->startSection('title', 'Message Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('messages.index')); ?>" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-300">
            <i class="bi bi-arrow-left"></i>
            Back to Messages
        </a>
    </div>

    <section class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40">
        <div class="border-b border-gray-800 p-6">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h1 class="text-2xl font-semibold text-white">
                        <?php echo e($message->subject ?: 'No Subject'); ?>

                    </h1>
                    <div class="mt-3 flex flex-wrap items-center gap-4 text-sm text-gray-400">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-person-circle"></i>
                            <span>From: <strong class="text-gray-300"><?php echo e($message->sender_type ?? 'System'); ?></strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-arrow-right-circle"></i>
                            <span>To: <strong class="text-gray-300"><?php echo e(ucfirst($message->recipient_type)); ?> #<?php echo e($message->recipient_id); ?></strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="bi bi-calendar-event"></i>
                            <span><?php echo e($message->created_at->format('M d, Y g:i A')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="prose prose-invert max-w-none">
                <div class="whitespace-pre-wrap text-gray-300"><?php echo e($message->message); ?></div>
            </div>
        </div>

        <?php if($message->event_id): ?>
            <div class="border-t border-gray-800 bg-gray-800/30 p-4">
                <p class="text-sm text-gray-400">
                    <i class="bi bi-calendar-check"></i>
                    Related to Event ID: <strong class="text-gray-300"><?php echo e($message->event_id); ?></strong>
                </p>
            </div>
        <?php endif; ?>
    </section>

    <div class="mt-6 flex items-center gap-3">
        <a href="<?php echo e(route('messages.create')); ?>" class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-400">
            <i class="bi bi-reply"></i>
            Reply
        </a>
        <form action="<?php echo e(route('messages.destroy', $message)); ?>" method="POST" class="inline" onsubmit="return confirm('Delete this message?')">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-red-500/30 bg-red-500/10 px-5 py-2.5 text-sm font-semibold text-red-400 transition hover:bg-red-500/20">
                <i class="bi bi-trash"></i>
                Delete
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/messages/show.blade.php ENDPATH**/ ?>