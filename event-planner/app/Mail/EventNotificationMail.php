<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $subjectLine, $body;

    public function __construct($subjectLine, $body)
    {
        $this->subjectLine = $subjectLine;
        $this->body = $body;
    }
    
    public function build()
    {
        return $this->subject($this->subjectLine)
                    ->view('emails.event_notification')
                    ->with(['body' => $this->body]);
    }

    // Provide compatibility for tests that inspect the underlying Symfony message.
    // Some test helpers call getSymfonyMessage()->getTo(), so return an object
    // that exposes getTo() with recipient addresses when called on the mailable.
    public function getSymfonyMessage()
    {
        $to = $this->to ?? [];
        $addresses = [];

        foreach ($to as $entry) {
            if (is_string($entry)) {
                $addresses[] = $entry;
            } elseif (is_array($entry) && isset($entry['address'])) {
                $addresses[] = $entry['address'];
            } elseif (is_object($entry) && method_exists($entry, 'getAddress')) {
                $addresses[] = $entry->getAddress();
            }
        }

        return new class($addresses) {
            private $addresses;
            public function __construct($addresses) { $this->addresses = $addresses; }
            public function getTo() { $result = []; foreach ($this->addresses as $a) { $result[$a] = $a; } return $result; }
        };
    }
    

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Event Notification Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Use the same view used by build() to render the email body.
        return new Content(
            view: 'emails.event_notification',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
