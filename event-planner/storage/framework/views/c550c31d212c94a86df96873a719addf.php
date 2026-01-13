

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-emerald-400">Planner Dashboard</p>
        <h1 class="text-3xl font-semibold text-white">Budget Overview</h1>
        <p class="text-sm text-gray-400">Manage budgets and expenses across all events</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Budget Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Budget</p>
                        <p class="text-3xl font-bold text-white mt-2">₹<?php echo e(number_format($totalBudget)); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-wallet2 text-3xl text-emerald-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Total Expenses</p>
                        <p class="text-3xl font-bold text-white mt-2">₹<?php echo e(number_format($totalExpenses)); ?></p>
                    </div>
                    <div class="w-14 h-14 bg-red-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-graph-down text-3xl text-red-400"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400">Remaining</p>
                        <p class="text-3xl font-bold <?php echo e($remainingBudget >= 0 ? 'text-emerald-400' : 'text-red-400'); ?> mt-2">
                            ₹<?php echo e(number_format($remainingBudget)); ?>

                        </p>
                    </div>
                    <div class="w-14 h-14 bg-sky-500/10 rounded-xl flex items-center justify-center">
                        <i class="bi bi-piggy-bank text-3xl text-sky-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Budget Breakdown -->
        <?php if($myEvents->isNotEmpty()): ?>
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40 overflow-hidden">
                <div class="p-6 border-b border-gray-800 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Event Budgets</h3>
                    <a href="<?php echo e(route('events.index')); ?>" class="text-sm text-emerald-400 hover:text-emerald-300">
                        View All Events →
                    </a>
                </div>

                <div class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $myEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $eventExpenses = $event->expenses->sum('amount');
                            $eventRemaining = $event->budget - $eventExpenses;
                            $percentUsed = $event->budget > 0 ? ($eventExpenses / $event->budget) * 100 : 0;
                        ?>
                        
                        <div class="p-6 hover:bg-gray-800/30 transition-colors">
                            <div class="flex items-start justify-between gap-6 mb-4">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-base font-medium text-white mb-1"><?php echo e($event->name); ?></h4>
                                    <p class="text-sm text-gray-400">
                                        <i class="bi bi-calendar3 mr-1"></i><?php echo e(\Carbon\Carbon::parse($event->event_date)->format('M j, Y')); ?>

                                    </p>
                                </div>
                                <a href="<?php echo e(route('budgets.index', $event->id)); ?>" 
                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    Manage Budget
                                </a>
                            </div>

                            <!-- Budget Progress -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-400">Budget: ₹<?php echo e(number_format($event->budget)); ?></span>
                                    <span class="text-gray-400">Spent: ₹<?php echo e(number_format($eventExpenses)); ?></span>
                                </div>
                                
                                <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                                    <div class="h-full rounded-full transition-all <?php echo e($percentUsed > 90 ? 'bg-red-500' : ($percentUsed > 75 ? 'bg-amber-500' : 'bg-emerald-500')); ?>" 
                                        style="width: <?php echo e(min($percentUsed, 100)); ?>%"></div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-500"><?php echo e(number_format($percentUsed, 1)); ?>% used</span>
                                    <span class="text-sm font-medium <?php echo e($eventRemaining >= 0 ? 'text-emerald-400' : 'text-red-400'); ?>">
                                        ₹<?php echo e(number_format($eventRemaining)); ?> remaining
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="rounded-2xl border border-gray-800 bg-gray-900/70 p-16 shadow-xl shadow-gray-900/40">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-800/50 rounded-full mb-4">
                        <i class="bi bi-wallet2 text-4xl text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">No Events Yet</h3>
                    <p class="text-gray-400 mb-4">Create an event to start managing budgets.</p>
                    <a href="<?php echo e(route('events.create')); ?>" class="inline-block px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-xl transition-colors">
                        Create Event
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/planner/budgets.blade.php ENDPATH**/ ?>