<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seating Arrangements for <?php echo e($event->name); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/seating.js']); ?>
    <?php echo $__env->make('partials.seating-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body>
    <?php
        $capacity = (int) ($event->seating_capacity ?? 12);
        $assignedGuestIds = collect();

        if (isset($tables) && $tables->count()) {
            foreach ($tables as $table) {
                foreach ($table->guests as $tableGuest) {
                    if ($tableGuest->guest) {
                        $assignedGuestIds->push($tableGuest->guest->id);
                    }
                }
            }
        }

        foreach ($seatingArrangements as $arrangement) {
            if ($arrangement->guest) {
                $assignedGuestIds->push($arrangement->guest->id);
            }
        }

        $assignedGuestIds = $assignedGuestIds->unique()->filter();

        $unassignedGuests = $guests->filter(fn ($guest) => !$assignedGuestIds->contains($guest->id))->values();

        $fallbackSeats = collect(range(1, $capacity))->map(function ($index) use ($seatingArrangements) {
            $seatId = 'seat-' . $index;
            $label = 'Seat ' . $index;
            $assignment = $seatingArrangements->first(function ($arrangement) use ($seatId, $label) {
                return $arrangement->seat_number === $seatId || $arrangement->seat_number === $label;
            });

            return [
                'id' => $seatId,
                'label' => $label,
                'guest' => $assignment && $assignment->guest ? $assignment->guest : null,
            ];
        });
    ?>
    <div class="container" data-seating-root data-seat-capacity="<?php echo e($capacity); ?>">
        <h1>Seating Arrangements for <?php echo e($event->name); ?></h1>

        <div style="display:flex;gap:1.5rem;align-items:flex-start;">
            <div style="flex:1;">
                <h2 style="margin-bottom:0.5rem">Guests</h2>
                <ul data-guest-list <?php if($unassignedGuests->isEmpty()): ?> hidden <?php endif; ?> style="list-style:none;padding:0;border:1px solid #ddd;border-radius:6px;padding:8px;min-height:200px;background:#fff">
                    <?php $__currentLoopData = $unassignedGuests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li
                            style="padding:6px;border-bottom:1px solid #f0f0f0;cursor:grab;"
                            data-guest-id="<?php echo e($guest->id); ?>"
                            data-guest-name="<?php echo e(e($guest->name)); ?>"
                            draggable="true">
                            <?php echo e($guest->name); ?>

                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <p data-guest-empty <?php if($unassignedGuests->isNotEmpty()): ?> hidden <?php endif; ?>>No unassigned guests.</p>
            </div>

            <div style="flex:2;">
                <h2 style="margin-bottom:0.5rem">Seating Chart</h2>
                <?php if(auth()->id() === $event->user_id): ?>
                    <form action="<?php echo e(route('events.tables.store', $event)); ?>" method="POST" style="display:flex;gap:8px;margin-bottom:12px;align-items:center">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="name" placeholder="Table name (optional)" style="padding:6px;border:1px solid #ddd;border-radius:4px" />
                        <input type="number" name="seats_count" min="1" max="200" placeholder="Seats" style="width:80px;padding:6px;border:1px solid #ddd;border-radius:4px" />
                        <button type="submit" style="padding:6px 10px;background:#10b981;color:#fff;border-radius:6px;border:none;cursor:pointer">Create table</button>
                    </form>
                <?php endif; ?>
                <div>
                    <?php if(isset($tables) && $tables->count()): ?>
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px">
                            <?php $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $table): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div
                                    class="table-card"
                                    id="table-card-<?php echo e($table->id); ?>"
                                    data-table-card="<?php echo e($table->id); ?>"
                                    data-update-url="<?php echo e(route('events.tables.update', [$event, $table])); ?>"
                                    data-delete-url="<?php echo e(route('events.tables.destroy', [$event, $table])); ?>"
                                    style="background:#fff;border:1px solid #e6e6e6;padding:12px;border-radius:8px">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                                        <strong><?php echo e($table->name ?? 'Table '.$table->id); ?></strong>
                                        <div style="display:flex;gap:8px;align-items:center">
                                            <small id="table-seats-<?php echo e($table->id); ?>"><?php echo e($table->seats_count); ?> seats</small>
                                            <?php if(auth()->id() === $event->user_id): ?>
                                                <button type="button" onclick="openEditModal(<?php echo e($table->id); ?>, <?php echo json_encode($table->name); ?>, <?php echo e($table->seats_count); ?>)" style="background:#fff;border:1px solid #e6e6e6;padding:6px;border-radius:6px;cursor:pointer">Edit</button>
                                                <button type="button" onclick="openDeleteModal(<?php echo e($table->id); ?>)" style="background:#fee2e2;border:1px solid #fecaca;padding:6px;border-radius:6px;cursor:pointer">Delete</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
                                        <?php for($i=1;$i<=$table->seats_count;$i++): ?>
                                            <?php
                                                $seatLabel = 'table-'.$table->id.'-seat-'.$i;
                                                $tg = $table->guests->firstWhere('seat_number', $i);
                                                $seatGuest = $tg && $tg->guest ? $tg->guest : null;
                                            ?>
                                            <div
                                                class="seat"
                                                data-seat-id="<?php echo e($seatLabel); ?>"
                                                data-seat-label="Seat <?php echo e($i); ?>"
                                                data-seat-dropzone
                                                <?php if($seatGuest): ?>
                                                    data-guest-id="<?php echo e($seatGuest->id); ?>"
                                                    data-guest-name="<?php echo e(e($seatGuest->name)); ?>"
                                                <?php endif; ?>
                                                tabindex="0"
                                                aria-label="<?php echo e(($table->name ?? 'Table '.$table->id) . ' seat '.$i); ?>"
                                                style="min-height:56px;border:1px dashed #cbd5e1;border-radius:6px;padding:8px;background:#fff">
                                                <div style="font-weight:600;margin-bottom:6px;">Seat <?php echo e($i); ?></div>
                                                <div data-seat-guest <?php if(!$seatGuest): ?> hidden <?php endif; ?>>
                                                    <div style="padding:4px;background:#eef2ff;border-radius:4px;margin-bottom:6px" data-seat-guest-name><?php echo e($seatGuest?->name); ?></div>
                                                    <button type="button" data-seat-clear style="background:#fee2e2;border:1px solid #fecaca;padding:4px;border-radius:4px;cursor:pointer">Clear</button>
                                                </div>
                                                <div data-seat-empty style="min-height:28px;color:#94a3b8" <?php if($seatGuest): ?> hidden <?php endif; ?>>(empty)</div>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px">
                            <?php $__currentLoopData = $fallbackSeats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($guest = $seat['guest']); ?>
                                <div
                                    class="seat"
                                    data-seat-id="<?php echo e($seat['id']); ?>"
                                    data-seat-label="<?php echo e($seat['label']); ?>"
                                    data-seat-dropzone
                                    <?php if($guest): ?>
                                        data-guest-id="<?php echo e($guest->id); ?>"
                                        data-guest-name="<?php echo e(e($guest->name)); ?>"
                                    <?php endif; ?>
                                    tabindex="0"
                                    aria-label="<?php echo e($seat['label']); ?>"
                                    style="min-height:70px;border:1px dashed #cbd5e1;border-radius:6px;padding:8px;background:#fff">
                                    <div style="font-weight:600;margin-bottom:6px;"><?php echo e($seat['label']); ?></div>
                                    <div data-seat-guest <?php if(!$guest): ?> hidden <?php endif; ?>>
                                        <div style="padding:4px;background:#eef2ff;border-radius:4px;margin-bottom:6px" data-seat-guest-name><?php echo e($guest?->name); ?></div>
                                        <button type="button" data-seat-clear style="background:#fee2e2;border:1px solid #fecaca;padding:4px;border-radius:4px;cursor:pointer">Clear</button>
                                    </div>
                                    <div data-seat-empty style="min-height:28px;color:#94a3b8" <?php if($guest): ?> hidden <?php endif; ?>>(empty)</div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <form id="seating-form" method="POST" class="hidden">
            <?php echo csrf_field(); ?>
        </form>
    </div>

    <!-- Table Edit Modal -->
    <div id="table-edit-modal" role="dialog" aria-modal="true" aria-hidden="true" style="display:none;position:fixed;inset:0;align-items:center;justify-content:center;background:rgba(0,0,0,0.4);z-index:9999">
        <div id="table-edit-dialog" style="background:#fff;color:#111;padding:16px;border-radius:8px;max-width:420px;width:100%;box-shadow:0 8px 30px rgba(0,0,0,0.25)" tabindex="-1">
            <h3 style="margin:0 0 8px 0">Edit Table</h3>
            <form id="table-edit-form" onsubmit="submitEditModal(event)">
                <input type="hidden" id="edit-table-id" name="table_id" />
                <div style="margin-bottom:8px">
                    <label for="edit-table-name" style="display:block;font-weight:600;margin-bottom:4px">Table name</label>
                    <input id="edit-table-name" name="name" type="text" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:6px" />
                </div>
                <div style="margin-bottom:12px">
                    <label for="edit-table-seats" style="display:block;font-weight:600;margin-bottom:4px">Seats count</label>
                    <input id="edit-table-seats" name="seats_count" type="number" min="1" max="200" style="width:120px;padding:8px;border:1px solid #ddd;border-radius:6px" />
                </div>
                <div style="display:flex;gap:8px;justify-content:flex-end">
                    <button type="button" id="edit-cancel" onclick="closeEditModal()" style="background:#efefef;border:none;padding:8px 12px;border-radius:6px">Cancel</button>
                    <button type="submit" id="edit-save" style="background:#10b981;color:#fff;border:none;padding:8px 12px;border-radius:6px">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete confirmation modal -->
    <div id="table-delete-modal" role="dialog" aria-modal="true" aria-hidden="true" style="display:none;position:fixed;inset:0;align-items:center;justify-content:center;background:rgba(0,0,0,0.35);z-index:9999">
        <div style="background:#fff;padding:16px;border-radius:8px;max-width:420px;width:100%;box-shadow:0 8px 30px rgba(0,0,0,0.25)">
            <h3 style="margin:0 0 8px 0">Delete Table</h3>
            <p id="delete-message" style="margin:0 0 12px">Are you sure you want to delete this table? This will remove seat assignments.</p>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" onclick="closeDeleteModal()" style="background:#efefef;border:none;padding:8px 12px;border-radius:6px">Cancel</button>
                <button type="button" id="confirm-delete-btn" style="background:#ef4444;color:#fff;border:none;padding:8px 12px;border-radius:6px">Delete</button>
            </div>
        </div>
    </div>

    <!-- Snackbar for undo -->
    <div id="undo-snackbar" role="status" aria-live="polite" style="position:fixed;right:16px;bottom:16px;display:none;background:#111;color:#fff;padding:10px 14px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.2);z-index:10000;">
        <span id="snack-text">Table deleted</span>
        <button id="snack-undo" style="margin-left:12px;background:transparent;border:1px solid rgba(255,255,255,0.12);color:#fff;padding:6px 8px;border-radius:6px;cursor:pointer">Undo</button>
    </div>

    <?php echo $__env->make('partials.seating-scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>












<?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/seating_arrangements/index.blade.php ENDPATH**/ ?>