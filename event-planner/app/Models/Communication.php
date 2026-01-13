<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Attachment;

class Communication extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'recipient_type', 'recipient_id', 'subject', 'message', 'sender_type', 'sender_id', 'auth_used'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
}

