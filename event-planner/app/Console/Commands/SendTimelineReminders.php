<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Timeline;
use App\Notifications\TimelineReminder;
use Carbon\Carbon;

class SendTimelineReminders extends Command
{
    protected $signature = 'timeline:send-reminders {--hours=1 : lookahead window in hours}';
    protected $description = 'Send email reminders for timeline tasks starting within the next N hours.';

    public function handle()
    {
        $hours = (int) $this->option('hours');
        $now = Carbon::now();
        $until = $now->copy()->addHours($hours);

        $this->info("Scanning timelines between {$now} and {$until}");

        $timelines = Timeline::with('event.user')->whereBetween('start_time', [$now, $until])->get();

        foreach ($timelines as $t) {
            $user = $t->event->user;
            if ($user && $user->email) {
                $user->notify(new TimelineReminder($t));
                $this->info("Notified user {$user->email} for task {$t->task}");
            }
        }

        return 0;
    }
}
