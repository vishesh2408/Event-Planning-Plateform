<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Guest;
use App\Models\Event;

class GuestInviteMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $guest;
    public $event;

    public function __construct(Guest $guest, Event $event)
    {
        $this->guest = $guest;
        $this->event = $event;
    }

    public function build()
    {
        $rsvpUrl = route('rsvp.show', $this->guest->token);
        return $this->subject('You are invited: ' . $this->event->title)
                    ->view('emails.guest_invite')
                    ->with(['guest' => $this->guest, 'event' => $this->event, 'rsvpUrl' => $rsvpUrl]);
    }
}
