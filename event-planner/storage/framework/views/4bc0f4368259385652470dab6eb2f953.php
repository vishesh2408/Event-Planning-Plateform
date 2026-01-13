<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
$maxWidthClass = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
?>

<div
    data-modal-wrapper
    data-modal-name="<?php echo e($name); ?>"
    data-modal-focusable="<?php echo e($attributes->has('focusable') ? 'true' : 'false'); ?>"
    aria-hidden="<?php echo e($show ? 'false' : 'true'); ?>"
    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50 <?php echo e($show ? '' : 'hidden'); ?>"
>
    <div
        data-modal-backdrop
        class="fixed inset-0 bg-gray-500/80"
        role="presentation"
    ></div>

    <div
        data-modal-panel
        role="dialog"
        aria-modal="true"
        tabindex="-1"
        class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full <?php echo e($maxWidthClass); ?> sm:mx-auto"
    >
        <?php echo e($slot); ?>

    </div>
</div>
<?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/components/modal.blade.php ENDPATH**/ ?>