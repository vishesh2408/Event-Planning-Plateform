

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Ratings for <?php echo e($vendor->name); ?></h1>

    <p>Average rating: <strong><?php echo e(number_format($vendor->averageRating(), 2)); ?></strong></p>

    <form action="<?php echo e(route('vendors.ratings.store', $vendor->id)); ?>" method="POST" class="mb-6">
        <?php echo csrf_field(); ?>
        <label for="rating">Your rating (1-5)</label>
        <select name="rating" id="rating" required>
            <option value="">Choose...</option>
            <?php for($i=1;$i<=5;$i++): ?>
                <option value="<?php echo e($i); ?>"><?php echo e($i); ?></option>
            <?php endfor; ?>
        </select>

        <div class="mt-2">
            <label for="notes">Notes (optional)</label><br>
            <textarea name="notes" id="notes" rows="3" class="w-full"></textarea>
        </div>

        <button type="submit" class="mt-2 btn btn-primary">Submit Rating</button>
    </form>

    <h2>All ratings</h2>
    <?php if($ratings->count()): ?>
        <ul>
            <?php $__currentLoopData = $ratings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <strong><?php echo e($r->rating); ?>/5</strong> by <?php echo e($r->user?->name ?? 'Guest'); ?> — <?php echo e($r->created_at->diffForHumans()); ?>

                    <?php if($r->notes): ?>
                        <div class="ml-4"><?php echo e($r->notes); ?></div>
                    <?php endif; ?>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <?php echo e($ratings->links()); ?>

    <?php else: ?>
        <p>No ratings yet.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendors/ratings/index.blade.php ENDPATH**/ ?>