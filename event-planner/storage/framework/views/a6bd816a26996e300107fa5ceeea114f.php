
        

        
         




<?php $__env->startSection('content'); ?>

<div class="form-container">
    <h2 class="form-title">Create Event</h2>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <strong>Whoops!</strong> Please fix the following errors:
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>• <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('events.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo $__env->make('events.form', ['buttonText' => 'Create Event'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
</div>

<?php echo $__env->make('vendors._inline_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- Background animation removed -->
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/events/create.blade.php ENDPATH**/ ?>