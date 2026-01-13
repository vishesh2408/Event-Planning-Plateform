

<?php $__env->startSection('content'); ?>
<div class="rounded-2xl bg-slate-900/70 p-10 text-center text-white shadow-xl shadow-slate-900/40">
    <p class="text-lg font-semibold">No events available yet</p>
    <p class="mt-2 text-sm text-slate-300">Create your first event to unlock seating arrangements.</p>
    <a
        href="<?php echo e(route('events.create')); ?>"
        class="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/30 transition hover:bg-indigo-500"
    >
        Create Event
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/seating_arrangements/empty.blade.php ENDPATH**/ ?>