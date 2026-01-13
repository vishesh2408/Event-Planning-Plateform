<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Table;
use App\Models\TableGuest;

class MigrateSeatingToTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seating:migrate-tables {--dry-run : Do not persist changes, just show what would happen} {--event= : Filter by event id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate legacy seating_arrangements rows into tables and table_guests (idempotent, supports --dry-run and --event).';

    public function handle()
    {
        if (! Schema::hasTable('seating_arrangements')) {
            $this->info('No legacy table `seating_arrangements` found; nothing to do.');
            return 0;
        }

        $eventFilter = $this->option('event');
        $dryRun = (bool) $this->option('dry-run');

        $query = DB::table('seating_arrangements')->select('id','event_id','guest_id','seat_number');
        if ($eventFilter) {
            $query->where('event_id', $eventFilter);
        }

        $rows = $query->get();

        if ($rows->isEmpty()) {
            $this->info('No seating rows found to migrate.');
            return 0;
        }

        $grouped = $rows->groupBy('event_id');

        $eventsProcessed = 0;
        $tablesCreated = 0;
        $guestsInserted = 0;

        foreach ($grouped as $eventId => $rowsForEvent) {
            $eventsProcessed++;
            $this->line("\nEvent ID: {$eventId} — {$rowsForEvent->count()} legacy rows");

            // Determine whether an existing target table exists
            $existing = Table::where('event_id', $eventId)->where('name', 'Migrated Seating')->first();
            $table = null;
            $seatsCount = max(1, $rowsForEvent->count());
            if ($existing) {
                $table = $existing;
                $this->line('Using existing table id: ' . $table->id . ' (name: ' . $table->name . ')');
            } else {
                if ($dryRun) {
                    $this->line("  would create table 'Migrated Seating' with seats_count={$seatsCount} for event {$eventId}");
                } else {
                    $table = Table::create([
                        'event_id' => $eventId,
                        'name' => 'Migrated Seating',
                        'seats_count' => $seatsCount,
                    ]);
                    $tablesCreated++;
                    $this->line('Created target table id: ' . $table->id . ' (name: ' . $table->name . ')');
                }
            }

            foreach ($rowsForEvent as $r) {
                $seatNumber = isset($r->seat_number) ? (string)$r->seat_number : null;
                // fallback for other possible legacy column names
                if ($seatNumber === null && isset($r->seat_label)) {
                    $seatNumber = (string)$r->seat_label;
                }
                if ($seatNumber === null && isset($r->seat)) {
                    $seatNumber = (string)$r->seat;
                }

                // idempotent: skip if a matching TableGuest already exists for this guest or seat
                $existsQuery = TableGuest::query();
                if ($table) {
                    // we have a concrete target table (existing or just-created)
                    $existsQuery->where('table_id', $table->id);
                } else {
                    // dry-run case where table isn't created: check for any TableGuest
                    // that belongs to a table for this same event to detect previously
                    // migrated rows (idempotency check without relying on $table->id)
                    $existsQuery->whereHas('table', function($q) use ($eventId) {
                        $q->where('event_id', $eventId);
                    });
                }

                $exists = $existsQuery->where(function($q) use ($r, $seatNumber) {
                        $q->where('guest_id', $r->guest_id);
                        if ($seatNumber !== null) {
                            $q->orWhere('seat_number', $seatNumber);
                        }
                    })->exists();

                if ($exists) {
                    $this->line("  skipping guest {$r->guest_id} seat {$seatNumber} (already present)");
                    continue;
                }

                if ($dryRun) {
                    $tableIdShown = $table ? $table->id : 'n/a';
                    $this->line("  would insert table_guest table_id={$tableIdShown} guest_id={$r->guest_id} seat={$seatNumber}");
                    $guestsInserted++;
                } else {
                    TableGuest::create([
                        'table_id' => $table->id,
                        'guest_id' => $r->guest_id,
                        'seat_number' => $seatNumber,
                    ]);
                    $guestsInserted++;
                    $this->line("  inserted table_guest guest={$r->guest_id} seat={$seatNumber}");
                }
            }

            $this->line('  done for event');
        }

        $this->info("Processed {$eventsProcessed} event(s), created {$tablesCreated} table(s), inserted/would-insert {$guestsInserted} table_guest(s)");
        return 0;
    }
}
