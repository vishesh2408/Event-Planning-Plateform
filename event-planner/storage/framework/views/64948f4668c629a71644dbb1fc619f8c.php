<?php
    use Carbon\Carbon;
    $isEdit = isset($event);
    $title = $isEdit ? old('title', $event->title) : old('title');
    $eventDate = $isEdit ? old('date', optional($event->date)->format('Y-m-d')) : old('date');
    $location = $isEdit ? old('location', $event->location) : old('location');
    $budget = $isEdit ? old('budget', $event->budget) : old('budget');
    $type = $isEdit ? old('type', $event->type) : old('type');
    $startTime = $isEdit && $event->start_time ? Carbon::parse($event->start_time)->format('Y-m-d\TH:i') : old('start_time');
    $endTime = $isEdit && $event->end_time ? Carbon::parse($event->end_time)->format('Y-m-d\TH:i') : old('end_time');
    $selectedVendor = $isEdit ? old('vendor_id', $event->vendor_id) : old('vendor_id');
?>

<div class="form-group">
    <label for="title" class="form-label">Title</label>
    <input type="text" name="title" id="title" class="form-input" value="<?php echo e($title); ?>" required>
        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="form-group">
    <label for="date" class="form-label">Event Date</label>
    <input type="date" name="date" id="date" class="form-input" value="<?php echo e($eventDate); ?>" required>
        <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="form-group-grid">
    <div class="form-group">
        <label for="location" class="form-label">Location</label>
        <input type="text" name="location" id="location" class="form-input" value="<?php echo e($location); ?>">
        <?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-group">
        <label for="budget" class="form-label">Budget</label>
        <input type="number" step="0.01" name="budget" id="budget" class="form-input" value="<?php echo e($budget); ?>">
        <?php $__errorArgs = ['budget'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-group">
        <label for="type" class="form-label">Type</label>
        <input type="text" name="type" id="type" class="form-input" value="<?php echo e($type); ?>">
        <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div class="form-group-grid">
    <div class="form-group">
        <label for="seating_capacity" class="form-label">Seating Capacity</label>
        <input type="number" name="seating_capacity" id="seating_capacity" class="form-input" value="<?php echo e($isEdit ? old('seating_capacity', $event->seating_capacity ?? 12) : old('seating_capacity', 12)); ?>" min="1">
        <?php $__errorArgs = ['seating_capacity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div class="form-group-grid">
    <div class="form-group">
        <label for="start_time" class="form-label">Start Time</label>
        <input type="datetime-local" name="start_time" id="start_time" class="form-input" value="<?php echo e($startTime); ?>">
        <?php $__errorArgs = ['start_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-group">
        <label for="end_time" class="form-label">End Time</label>
        <input type="datetime-local" name="end_time" id="end_time" class="form-input" value="<?php echo e($endTime); ?>">
        <?php $__errorArgs = ['end_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-group">
        <label for="vendor_id" class="form-label">Select Vendor</label>
        <select name="vendor_id" id="vendor_id" class="form-select">
            <option value="">-- None --</option>
            <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($vendor->id); ?>" data-cost="<?php echo e($vendor->cost ?? 0); ?>" <?php echo e((string)$selectedVendor === (string)$vendor->id ? 'selected' : ''); ?>>
                    <?php echo e($vendor->name); ?> (<?php echo e($vendor->service_type); ?>)
                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['vendor_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="error-box mt-2"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div class="form-group">
    <p id="vendor-preview" class="text-gray-400">Selected vendor cost: <strong id="vendor-cost">₹0.00</strong> &nbsp;|&nbsp; Estimated total: <strong id="estimated-total">₹0.00</strong></p>
</div>

<button
    type="submit"
    class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-lg shadow-indigo-600/30 transition hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
>
    <?php echo e($buttonText ?? 'Save'); ?>

</button>

<script>
    (function(){
        const vendorSelect = document.getElementById('vendor_id');
        const vendorCostEl = document.getElementById('vendor-cost');
        const estTotalEl = document.getElementById('estimated-total');
        const startInput = document.getElementById('start_time');
        const endInput = document.getElementById('end_time');
        const budgetInput = document.getElementById('budget');

        function parseCost(val){
            const n = parseFloat(val);
            return isNaN(n) ? 0 : n;
        }

        function updatePreview(){
            const selected = vendorSelect.selectedOptions[0];
            const vendorCost = selected ? parseCost(selected.dataset.cost) : 0;
            vendorCostEl.textContent = '₹' + vendorCost.toFixed(2);

            let total = parseCost(budgetInput.value);
            // If times present and vendorCost available, add vendorCost scaled by duration
            if (startInput.value && endInput.value && vendorCost > 0){
                const start = new Date(startInput.value);
                const end = new Date(endInput.value);
                if (!isNaN(start.getTime()) && !isNaN(end.getTime()) && end > start){
                    const hours = Math.max(1, Math.round((end - start) / (1000*60*60)));
                    total = total + vendorCost * Math.max(1, Math.round(hours / 2));
                }
            }
            estTotalEl.textContent = '₹' + total.toFixed(2);
        }

        vendorSelect?.addEventListener('change', updatePreview);
        startInput?.addEventListener('change', updatePreview);
        endInput?.addEventListener('change', updatePreview);
        budgetInput?.addEventListener('input', updatePreview);

        // initialize
        updatePreview();
    })();
</script>
<?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/events/form.blade.php ENDPATH**/ ?>