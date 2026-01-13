<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vendor;
use Carbon\Carbon;

class ClearExpiredVendorSecrets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vendors:clear-expired-secrets {--dry-run} {--user-id=} {--actor-name=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear previous_vendor_secret entries that have expired for vendors.';

    public function handle()
    {
        $now = Carbon::now();

        $query = Vendor::whereNotNull('previous_vendor_secret')->whereNotNull('previous_vendor_secret_expires_at')->where('previous_vendor_secret_expires_at', '<=', $now);

        $count = $query->count();

        if ($this->option('dry-run')) {
            $this->info("Found {$count} expired previous_vendor_secret(s) to clear (dry-run).");
            return 0;
        }

        $cleared = [];

        $query->each(function (Vendor $vendor) use (&$cleared) {
            $vendor->previous_vendor_secret = null;
            $vendor->previous_vendor_secret_expires_at = null;
            $vendor->save();
            $cleared[] = $vendor->id;

            // Record activity for the cleanup (do not store secret value) only if enabled in config
            $logEnabled = config('vendors.cleanup.log_activity', true);
            if ($logEnabled) {
                $userId = $this->option('user-id') ?? config('vendors.cleanup.system_user_id');
                \App\Models\ActivityLog::create([
                    'user_id' => $userId,
                    'action' => 'vendor.secret.cleanup_cleared',
                    'subject_type' => Vendor::class,
                    'subject_id' => $vendor->id,
                    'data' => json_encode(array_filter([
                        'cleared_at' => now()->toDateTimeString(),
                        'actor_name' => $this->option('actor-name') ?? null,
                    ])),
                ]);
            }

            $this->line("Cleared expired secret for vendor #{$vendor->id}");
        });

        $this->info("Cleared {$count} expired previous vendor secrets.");

        // Optionally send a summarized report to configured recipients
        $recipients = config('vendors.cleanup.report_recipients');
        if (!empty($recipients) && $count > 0) {
            $emails = array_map('trim', explode(',', $recipients));
            try {
                \Illuminate\Support\Facades\Mail::to($emails)->send(new \App\Mail\VendorCleanupReport($cleared));
                $this->info('Sent cleanup report to: ' . implode(', ', $emails));
            } catch (\Exception $e) {
                $this->error('Failed to send cleanup report: ' . $e->getMessage());
            }
        }

        return 0;
    }
}
