<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Timeline;

class TimelineReminder extends Notification
{
    use Queueable;

    protected $timeline;

    public function __construct(Timeline $timeline)
    {
        $this->timeline = $timeline;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $t = $this->timeline;
        return (new MailMessage)
                    ->subject("Reminder: {$t->task} at {$t->start_time}")
                    ->line("Your task '{$t->task}' for event '{$t->event->title}' starts at {$t->start_time}.")
                    ->line($t->note ?? '')
                    ->action('View Event', url(route('events.show', $t->event_id)))
                    ->line('Thank you for using our event planning platform.');
    }
}

