







<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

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

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php if($status): ?>
    <!-- status component styles removed; convert to Tailwind utility classes in markup -->
    <div class="status-message-card" id="statusMessageCard">
        <div class="status-message-text">
            <?php echo e($status); ?>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const statusMessageCard = document.getElementById('statusMessageCard');
            if (statusMessageCard) {
                statusMessageCard.addEventListener('click', () => {
                    statusMessageCard.classList.add('hidden');
                    setTimeout(() => {
                        statusMessageCard.remove();
                    }, 200);
                });
            }
        });
    </script>
<?php endif; ?>
<?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/components/auth-session-status.blade.php ENDPATH**/ ?>