

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Admin Panel</p>
        <h1 class="text-3xl font-semibold text-white">Admin Settings</h1>
        <p class="text-sm text-gray-400">Configure system-wide settings</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-3xl mx-auto">
        <?php if(session('success')): ?>
            <div class="mb-6 rounded-lg border border-emerald-800 bg-emerald-900/20 p-4">
                <div class="flex items-center gap-3">
                    <i class="bi bi-check-circle text-emerald-400 text-xl"></i>
                    <p class="text-sm text-emerald-300"><?php echo e(session('success')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
            <div class="p-6 border-b border-gray-800">
                <h3 class="text-lg font-semibold text-white">System Configuration</h3>
            </div>

            <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" class="p-6 space-y-6">
                <?php echo csrf_field(); ?>
                
                <!-- Log cleanup activity -->
                <div class="space-y-2">
                    <label for="log_activity" class="block text-sm font-medium text-gray-300">
                        Log cleanup activity
                    </label>
                    <select 
                        name="log_activity" 
                        id="log_activity"
                        class="w-full rounded-xl border-2 border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/50 transition-colors"
                    >
                        <option value="1" <?php echo e($logActivity ? 'selected' : ''); ?>>Enabled</option>
                        <option value="0" <?php echo e(!$logActivity ? 'selected' : ''); ?>>Disabled</option>
                    </select>
                </div>

                <!-- Report recipients -->
                <div class="space-y-2">
                    <label for="report_recipients" class="block text-sm font-medium text-gray-300">
                        Report recipients (comma-separated emails)
                    </label>
                    <input 
                        type="text" 
                        name="report_recipients" 
                        id="report_recipients"
                        class="w-full rounded-xl border-2 border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 placeholder-gray-500 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/50 transition-colors" 
                        value="<?php echo e(old('report_recipients', $reportRecipients)); ?>"
                        placeholder="admin@example.com, manager@example.com"
                    >
                </div>

                <!-- System user -->
                <div class="space-y-2">
                    <label for="system_user_id" class="block text-sm font-medium text-gray-300">
                        System user (attribute automated actions to this user)
                    </label>
                    <select 
                        name="system_user_id" 
                        id="system_user_id"
                        class="w-full rounded-xl border-2 border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/50 transition-colors"
                    >
                        <option value="">(none)</option>
                        <?php $__currentLoopData = $systemUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $email): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($id); ?>" <?php echo e($systemUserId == $id ? 'selected' : ''); ?>><?php echo e($email); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Submit button -->
                <div class="pt-4 border-t border-gray-800">
                    <button 
                        type="submit" 
                        class="w-full px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white font-medium rounded-xl transition-colors shadow-lg shadow-sky-600/30"
                    >
                        Save settings
                    </button>
                </div>
            </form>
        </div>
    </div>

<?php $__env->startPush('styles'); ?>
<style>
    /* Force dark dropdown options across browsers */
    select option {
        background-color: #1f2937 !important;
        color: #f3f4f6 !important;
    }
    
    select {
        background-color: #1f2937 !important;
        color: #f3f4f6 !important;
    }
    
    /* Remove white background on focus */
    select:focus option {
        background-color: #1f2937 !important;
        color: #f3f4f6 !important;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/admin/settings.blade.php ENDPATH**/ ?>