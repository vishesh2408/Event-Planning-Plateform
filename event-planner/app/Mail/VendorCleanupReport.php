<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorCleanupReport extends Mailable
{
    use Queueable, SerializesModels;

    public $clearedIds;

    /**
     * Create a new message instance.
     */
    public function __construct(array $clearedIds)
    {
        $this->clearedIds = $clearedIds;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Vendor cleanup report')
                    ->view('emails.vendor_cleanup_report')
                    ->with(['cleared' => $this->clearedIds]);
    }
}
