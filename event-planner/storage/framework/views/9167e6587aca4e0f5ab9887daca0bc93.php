

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2>Send Message for <?php echo e($event->title); ?></h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('events.communications.store', $event)); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label>Recipient Type</label>
            <select name="recipient_type" class="form-control" required>
                <option value="guest">Guest</option>
                <option value="vendor">Vendor</option>
            </select>
        </div>

        <div class="form-group">
            <label>Recipient</label>
            <select name="recipient_id" class="form-control" required>
                <optgroup label="Guests">
                <?php $__currentLoopData = $guests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g->id); ?>"><?php echo e($g->name); ?> &lt;<?php echo e($g->email); ?>&gt;</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </optgroup>
                <optgroup label="Vendors">
                <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($v->id); ?>"><?php echo e($v->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </optgroup>
            </select>
        </div>

        <div class="form-group">
            <label>Subject</label>
            <input name="subject" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="6" required></textarea>
        </div>

        <button class="btn btn-primary mt-2">Send</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Communication</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- inline styles removed; use Tailwind utilities instead -->
</head>
<body>
    <div class="container">
        <h2>Send Message for Event: <?php echo e($event->name); ?></h2>
        <form action="<?php echo e(route('communications.store', $event)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label>Send To:</label><br>
                <label><input type="radio" name="recipient_type" value="guest" checked> Guest</label>
                <label><input type="radio" name="recipient_type" value="vendor"> Vendor</label>
            </div>

            <div class="mb-4">
                <label for="recipient_id">Recipient</label>
                <select name="recipient_id" required>
                    <optgroup label="Guests">
                        <?php $__currentLoopData = $guests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($guest->id); ?>"><?php echo e($guest->name); ?> (<?php echo e($guest->email); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </optgroup>
                    <optgroup label="Vendors">
                        <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($vendor->id); ?>"><?php echo e($vendor->name); ?> (<?php echo e($vendor->email); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="mb-4">
                <label for="subject">Subject</label>
                <input type="text" name="subject" required>
            </div>

            <div class="mb-4">
                <label for="message">Message</label>
                <textarea name="message" rows="5" required></textarea>
            </div>

            <button type="submit">Send</button>
        </form>
    </div>
</body>
</html>


















<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/communications/create.blade.php ENDPATH**/ ?>