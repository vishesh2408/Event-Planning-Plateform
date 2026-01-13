

<?php $__env->startSection('title', 'Guests'); ?>

<?php $__env->startSection('header'); ?>
    <div class="space-y-1">
        <p class="text-xs uppercase tracking-[0.3em] text-sky-400">Management</p>
        <h1 class="text-3xl font-semibold text-white">All Guests</h1>
        <p class="text-sm text-gray-400">View and manage guests across all your events.</p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto">
    <?php if($guests->isEmpty()): ?>
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 p-12 text-center shadow-xl shadow-gray-900/40">
            <div class="mx-auto max-w-md space-y-3">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-800">
                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white">No Guests Yet</h3>
                <p class="text-sm text-gray-400">Start by creating an event and adding guests to it.</p>
                <a href="<?php echo e(route('events.index')); ?>" class="mt-4 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-400">
                    View Events
                </a>
            </div>
        </section>
    <?php else: ?>
        <section class="rounded-2xl border border-gray-800 bg-gray-900/70 shadow-xl shadow-gray-900/40">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-gray-800">
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-400">
                            <th class="px-6 py-4 font-semibold">Name</th>
                            <th class="px-6 py-4 font-semibold">Email</th>
                            <th class="px-6 py-4 font-semibold">Event</th>
                            <th class="px-6 py-4 font-semibold">RSVP Status</th>
                            <th class="px-6 py-4 font-semibold">Added</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        <?php $__currentLoopData = $guests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="text-sm text-gray-300 transition hover:bg-gray-800/40">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-white"><?php echo e($guest->name); ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="mailto:<?php echo e($guest->email); ?>" class="text-sky-400 hover:underline"><?php echo e($guest->email); ?></a>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($guest->event): ?>
                                        <a href="<?php echo e(route('events.show', $guest->event)); ?>" class="text-emerald-400 hover:underline">
                                            <?php echo e($guest->event->title ?? $guest->event->name ?? 'Event #' . $guest->event_id); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-500">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php
                                        $rsvp = $guest->rsvps->first();
                                        $statusColor = match($rsvp?->status ?? 'pending') {
                                            'accepted' => 'bg-emerald-500/20 text-emerald-400',
                                            'declined' => 'bg-red-500/20 text-red-400',
                                            default => 'bg-gray-500/20 text-gray-400'
                                        };
                                    ?>
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium <?php echo e($statusColor); ?>">
                                        <?php echo e(ucfirst($rsvp?->status ?? 'pending')); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">
                                    <?php echo e($guest->created_at->diffForHumans()); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <?php if($guests->hasPages()): ?>
                <div class="border-t border-gray-800 px-6 py-4">
                    <?php echo e($guests->links()); ?>

                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/guests/index.blade.php ENDPATH**/ ?>