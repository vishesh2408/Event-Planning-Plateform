<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\SendTimelineReminders;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        SendTimelineReminders::class,
        \App\Console\Commands\ClearExpiredVendorSecrets::class,
        \App\Console\Commands\MigrateSeatingToTables::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Send reminders for timeline tasks starting within the next hour every 10 minutes
        $schedule->command('timeline:send-reminders --hours=1')->everyTenMinutes();
        // Run vendor secret cleanup daily at midnight
        $schedule->command('vendors:clear-expired-secrets')->dailyAt('00:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
