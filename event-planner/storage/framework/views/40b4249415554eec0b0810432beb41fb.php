

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Vendor Portal</p>
        <h1 class="text-3xl font-semibold text-white">Vendor Dashboard</h1>
        <p class="text-sm text-gray-400">Manage your vendor profile and view event bookings.</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Assigned Events</p>
                        <p class="text-3xl font-bold text-white mt-1"><?php echo e($vendorEventsCount ?? 0); ?></p>
                    </div>
                    <div class="p-3 bg-sky-500/10 rounded-xl">
                        <i class="bi bi-calendar-event text-2xl text-sky-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Pending Tasks</p>
                        <p class="text-3xl font-bold text-white mt-1"><?php echo e($pendingTasks ?? 0); ?></p>
                    </div>
                    <div class="p-3 bg-emerald-500/10 rounded-xl">
                        <i class="bi bi-clipboard-check text-2xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Files Uploaded</p>
                        <p class="text-3xl font-bold text-white mt-1"><?php echo e($filesUploaded ?? 0); ?></p>
                    </div>
                    <div class="p-3 bg-purple-500/10 rounded-xl">
                        <i class="bi bi-file-earmark-arrow-up text-2xl text-purple-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-5 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Rating</p>
                        <p class="text-3xl font-bold text-white mt-1"><?php echo e($avgRating ? number_format($avgRating, 2) : 'N/A'); ?></p>
                    </div>
                    <div class="p-3 bg-amber-500/10 rounded-xl">
                        <i class="bi bi-star-fill text-2xl text-amber-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Tasks & Events -->
            <div class="lg:col-span-2 space-y-6">
                <!-- My Tasks -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-semibold text-white">My Tasks</h3>
                        <span class="text-xs px-3 py-1 bg-emerald-500/10 text-emerald-400 rounded-full"><?php echo e($pendingTasks ?? 0); ?> Pending</span>
                    </div>

                    <?php if(isset($tasks) && $tasks->isNotEmpty()): ?>
                        <div class="space-y-3">
                            <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="p-4 border border-gray-800 rounded-xl hover:border-gray-700 transition-colors">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <h4 class="text-sm font-medium text-white"><?php echo e($task->title); ?></h4>
                                                <?php if($task->status === 'pending'): ?>
                                                    <span class="text-xs px-2 py-0.5 bg-amber-500/10 text-amber-400 rounded-full">Pending</span>
                                                <?php elseif($task->status === 'completed'): ?>
                                                    <span class="text-xs px-2 py-0.5 bg-emerald-500/10 text-emerald-400 rounded-full">Completed</span>
                                                <?php else: ?>
                                                    <span class="text-xs px-2 py-0.5 bg-sky-500/10 text-sky-400 rounded-full">In Progress</span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="text-xs text-gray-400 mb-2"><?php echo e($task->description); ?></p>
                                            <div class="flex items-center gap-4 text-xs text-gray-500">
                                                <span><i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($task->due_date)->format('M d, Y')); ?></span>
                                                <span><i class="bi bi-building mr-1"></i><?php echo e($task->event->name ?? 'N/A'); ?></span>
                                            </div>
                                        </div>
                                        <button class="text-sky-400 hover:text-sky-300 text-xs">
                                            Update
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-800/50 rounded-full mb-4">
                                <i class="bi bi-clipboard-check text-3xl text-gray-600"></i>
                            </div>
                            <p class="text-gray-400 text-sm">No tasks assigned yet</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Assigned Events -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Assigned Events</h3>

                    <?php if(isset($vendorEvents) && $vendorEvents->isNotEmpty()): ?>
                        <div class="space-y-3">
                            <?php $__currentLoopData = $vendorEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="p-4 border border-gray-800 rounded-xl hover:border-gray-700 transition-colors">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="text-sm font-medium text-white mb-2"><?php echo e($event->name); ?></h4>
                                            <div class="flex flex-wrap gap-4 text-xs text-gray-400">
                                                <span><i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M d, Y')); ?></span>
                                                <span><i class="bi bi-clock mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_time)->format('h:i A')); ?></span>
                                                <span><i class="bi bi-geo-alt mr-1"></i><?php echo e($event->location); ?></span>
                                            </div>
                                        </div>
                                        <a href="<?php echo e(route('events.show', $event->id)); ?>" class="text-sky-400 hover:text-sky-300 text-xs">
                                            View
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-800/50 rounded-full mb-4">
                                <i class="bi bi-calendar-event text-3xl text-gray-600"></i>
                            </div>
                            <p class="text-gray-400 text-sm">No events assigned yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Profile & Upload -->
            <div class="space-y-6">
                <!-- Vendor Profile -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Vendor Profile</h3>
                    <?php if($vendor): ?>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Name</p>
                                <p class="text-sm text-gray-200 font-medium"><?php echo e($vendor->name); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Service Type</p>
                                <p class="text-sm text-gray-200"><?php echo e($vendor->service_type); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Contact</p>
                                <p class="text-sm text-gray-200"><?php echo e($vendor->phone ?? $vendor->email); ?></p>
                            </div>
                            <a href="<?php echo e(route('vendors.show', $vendor->id)); ?>" class="inline-block text-sm text-sky-400 hover:text-sky-300">
                                View full profile →
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-gray-400">No vendor record found. Please contact admin.</p>
                    <?php endif; ?>
                </div>

                <!-- File Upload -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Upload Files</h3>
                    <form action="#" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs text-gray-400 mb-2">Select Event</label>
                                <select class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-sm text-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                    <option>Choose event...</option>
                                    <?php if(isset($vendorEvents) && $vendorEvents->isNotEmpty()): ?>
                                        <?php $__currentLoopData = $vendorEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($event->id); ?>"><?php echo e($event->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-400 mb-2">File Type</label>
                                <select class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-sm text-gray-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
                                    <option>Contract</option>
                                    <option>Invoice</option>
                                    <option>Report</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-400 mb-2">Choose File</label>
                                <input type="file" class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-sm text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:bg-sky-500 file:text-white hover:file:bg-sky-600">
                            </div>
                            <button type="submit" class="w-full px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Upload File
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Recent Ratings -->
                <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                    <h3 class="text-lg font-semibold text-white mb-5">Recent Ratings</h3>
                    <?php if(isset($ratings) && $ratings->isNotEmpty()): ?>
                        <div class="space-y-4">
                            <?php $__currentLoopData = $ratings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="pb-4 border-b border-gray-800 last:border-0 last:pb-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm text-gray-200"><?php echo e($rating->event->name ?? 'Event'); ?></span>
                                        <div class="flex items-center gap-1">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <i class="bi bi-star<?php echo e($i <= $rating->rating ? '-fill text-amber-400' : ' text-gray-600'); ?> text-xs"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <?php if($rating->review): ?>
                                        <p class="text-xs text-gray-400 line-clamp-2"><?php echo e($rating->review); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="bi bi-star text-3xl text-gray-600 mb-2"></i>
                            <p class="text-gray-400 text-xs">No ratings yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendor/dashboard.blade.php ENDPATH**/ ?>