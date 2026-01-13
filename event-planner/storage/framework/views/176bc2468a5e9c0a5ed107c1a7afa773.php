<?php $__env->startSection('title', 'Profile'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-8">
    <header>
        <p class="text-sm uppercase tracking-[0.3em] text-emerald-400">Account</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">Profile Overview</h1>
        <p class="mt-2 text-sm text-gray-400">Update the basics for your Event Planner account or remove it entirely.</p>
    </header>

    <section class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
        <form method="POST" action="<?php echo e(route('profile.update')); ?>" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('patch'); ?>

            <div class="mb-4 rounded-lg border border-gray-700 bg-gray-800/50 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400">Account Type</p>
                        <p class="mt-1 text-lg font-semibold text-white capitalize"><?php echo e($user->role ?? 'User'); ?></p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-sky-500">
                        <?php if($user->role === 'admin'): ?>
                            <i class="bi bi-shield-fill-check text-xl text-white"></i>
                        <?php elseif($user->role === 'vendor'): ?>
                            <i class="bi bi-building text-xl text-white"></i>
                        <?php elseif($user->role === 'guest'): ?>
                            <i class="bi bi-person text-xl text-white"></i>
                        <?php else: ?>
                            <i class="bi bi-calendar-event text-xl text-white"></i>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <img
                    id="avatarPreview"
                    src="<?php echo e($user->avatar_url); ?>"
                    alt="Profile photo preview"
                    class="h-20 w-20 rounded-2xl object-cover ring-2 ring-emerald-500/30"
                >
                <div class="space-y-2">
                    <label for="avatar" class="inline-flex items-center gap-2 rounded-xl border border-gray-700 bg-gray-900/70 px-4 py-2 text-sm font-semibold text-gray-100 cursor-pointer hover:border-emerald-400">
                        <i class="bi bi-upload"></i>
                        <span>Upload new photo</span>
                        <input type="file" name="avatar" id="avatar" accept="image/*" class="sr-only">
                    </label>
                    <p class="text-xs text-gray-500">PNG or JPG up to 3 MB.</p>
                    <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-400"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php echo e(old('name', $user->name)); ?>"
                    autocomplete="name"
                    class="mt-2 w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-2.5 text-gray-100 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400"
                    required
                >
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo e(old('email', $user->email)); ?>"
                    autocomplete="email"
                    class="mt-2 w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-2.5 text-gray-100 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400"
                    required
                >
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
                    Save Changes
                </button>
                <?php if(session('status') === 'profile-updated'): ?>
                    <span class="text-sm text-emerald-300">Profile updated successfully.</span>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-red-900/50 bg-red-950/40 p-6 text-red-200">
        <h2 class="text-xl font-semibold">Delete Account</h2>
        <p class="mt-2 text-sm text-red-100/80">Once your account is deleted, all of its resources and data will be permanently removed. This action cannot be undone.</p>
        <form method="POST" action="<?php echo e(route('profile.destroy')); ?>" class="mt-5 space-y-3">
            <?php echo csrf_field(); ?>
            <?php echo method_field('delete'); ?>
            <label class="block text-sm font-medium" for="password">Confirm with password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                class="w-full rounded-xl border border-red-900 bg-red-950/40 px-4 py-2 text-sm text-red-50 placeholder-red-200 focus:border-red-400 focus:ring-2 focus:ring-red-400"
                placeholder="Enter your password"
                required
            >
            <?php $__errorArgs = ['password', 'userDeletion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="text-sm text-red-200"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-red-900/40 transition hover:bg-red-500">
                Permanently Delete
            </button>
        </form>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('avatar');
        const preview = document.getElementById('avatarPreview');

        if (input && preview) {
            input.addEventListener('change', () => {
                const [file] = input.files || [];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = event => {
                    if (typeof event.target?.result === 'string') {
                        preview.src = event.target.result;
                    }
                };
                reader.readAsDataURL(file);
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/profile/edit.blade.php ENDPATH**/ ?>