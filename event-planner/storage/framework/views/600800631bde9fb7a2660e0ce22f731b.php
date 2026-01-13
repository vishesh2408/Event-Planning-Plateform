

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Vendor Portal</p>
        <h1 class="text-3xl font-semibold text-white">Upload Files</h1>
        <p class="text-sm text-gray-400">Upload documents, contracts, and deliverables</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-6xl mx-auto space-y-6">
        <?php if(session('success')): ?>
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4">
                <div class="flex items-center gap-3">
                    <i class="bi bi-check-circle-fill text-emerald-400 text-xl"></i>
                    <p class="text-emerald-400"><?php echo e(session('success')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
                <div class="flex items-center gap-3">
                    <i class="bi bi-exclamation-circle-fill text-red-400 text-xl"></i>
                    <p class="text-red-400"><?php echo e(session('error')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Upload Form -->
        <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
            <div class="p-6 border-b border-gray-800">
                <h3 class="text-lg font-semibold text-white">Upload New File</h3>
            </div>

            <form action="<?php echo e(route('vendor.uploads.store')); ?>" method="POST" enctype="multipart/form-data" class="p-6">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Select Event</label>
                        <select name="event_id" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option value="">Choose event...</option>
                            <?php $__currentLoopData = $vendorEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($event->id); ?>"><?php echo e($event->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- File Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">File Type</label>
                        <select name="file_type" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <option value="contract">Contract</option>
                            <option value="invoice">Invoice</option>
                            <option value="report">Report</option>
                            <option value="photo">Photo</option>
                            <option value="video">Video</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- File Upload -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Choose File (Max 10MB)</label>
                        <input type="file" name="file" required 
                            class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-gray-200 
                            file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 
                            file:text-sm file:bg-sky-600 file:text-white hover:file:bg-sky-700 
                            focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                <button type="submit" class="mt-6 px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white font-medium rounded-xl transition-colors">
                    <i class="bi bi-upload mr-2"></i>Upload File
                </button>
            </form>
        </div>

        <!-- Uploaded Files -->
        <?php if($uploads->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800">
                    <h3 class="text-lg font-semibold text-white">Uploaded Files</h3>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $uploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-5 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-center gap-4">
                                <!-- File Icon -->
                                <div class="w-12 h-12 bg-sky-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <?php if(str_contains($upload->file_type, 'image') || $upload->file_type === 'photo'): ?>
                                        <i class="bi bi-image text-2xl text-sky-400"></i>
                                    <?php elseif(str_contains($upload->file_type, 'video')): ?>
                                        <i class="bi bi-camera-video text-2xl text-purple-400"></i>
                                    <?php elseif(str_contains($upload->file_type, 'pdf') || $upload->file_type === 'contract'): ?>
                                        <i class="bi bi-file-earmark-pdf text-2xl text-red-400"></i>
                                    <?php else: ?>
                                        <i class="bi bi-file-earmark text-2xl text-gray-400"></i>
                                    <?php endif; ?>
                                </div>

                                <!-- File Info -->
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-white mb-1 truncate"><?php echo e($upload->file_name); ?></h4>
                                    <div class="flex flex-wrap gap-3 text-xs text-gray-500">
                                        <span><i class="bi bi-calendar-event mr-1"></i><?php echo e($upload->event->name); ?></span>
                                        <span><i class="bi bi-tag mr-1"></i><?php echo e(ucfirst($upload->file_type)); ?></span>
                                        <span><i class="bi bi-clock mr-1"></i><?php echo e(\Carbon\Carbon::parse($upload->created_at)->diffForHumans()); ?></span>
                                    </div>
                                </div>

                                <!-- Download Button -->
                                <a href="<?php echo e(Storage::url($upload->file_path)); ?>" target="_blank" 
                                    class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    <i class="bi bi-download mr-1"></i>Download
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendor/uploads.blade.php ENDPATH**/ ?>