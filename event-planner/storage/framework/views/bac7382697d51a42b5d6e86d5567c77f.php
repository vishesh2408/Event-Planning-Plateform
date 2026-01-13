

<?php $__env->startSection('title', 'New Message'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <header class="mb-6">
        <h1 class="text-2xl font-semibold text-white">Compose Message</h1>
        <p class="text-sm text-gray-400">Create a quick message to a recipient.</p>
    </header>

    <section class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
        <form method="POST" action="<?php echo e(route('messages.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Recipient</label>
                <select name="recipient_type" id="recipient_type" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100">
                    <option value="user">User</option>
                    <option value="guest">Guest</option>
                    <option value="vendor">Vendor</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Select recipient</label>
                <select name="recipient_id" id="recipient_id" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100">
                    <optgroup label="Users">
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option data-type="user" value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?> &lt;<?php echo e($u->email); ?>&gt;</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </optgroup>
                    <optgroup label="Guests">
                        <?php $__currentLoopData = $guests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option data-type="guest" value="<?php echo e($g->id); ?>"><?php echo e($g->name); ?> &lt;<?php echo e($g->email); ?>&gt;</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </optgroup>
                    <optgroup label="Vendors">
                        <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option data-type="vendor" value="<?php echo e($v->id); ?>"><?php echo e($v->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </optgroup>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Subject</label>
                <input name="subject" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300">Message</label>
                <textarea name="message" rows="6" class="mt-1 block w-full rounded-md bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100"></textarea>
            </div>

            <div class="flex items-center gap-3">
                <button class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-sm font-semibold text-white">Send</button>
                <a href="<?php echo e(route('messages.index')); ?>" class="text-sm text-gray-400">Cancel</a>
            </div>
        </form>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const recipientSelect = document.getElementById('recipient_id');
    const typeSelect = document.getElementById('recipient_type');
    if (!recipientSelect || !typeSelect) return;

    recipientSelect.addEventListener('change', function () {
        const opt = recipientSelect.selectedOptions[0];
        if (opt && opt.dataset && opt.dataset.type) {
            typeSelect.value = opt.dataset.type;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/messages/create.blade.php ENDPATH**/ ?>