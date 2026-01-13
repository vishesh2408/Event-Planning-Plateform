<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    //
        /**
         * @property int|null $event_id
         * @property string|null $recipient_type
         * @property int|null $recipient_id
         * @property string|null $subject
         * @property string|null $message
         * @property string|null $sender_type
         * @property int|null $sender_id
         */
        protected $fillable = [
            'event_id', 'recipient_type', 'recipient_id', 'subject', 'message', 'sender_type', 'sender_id',
        ];
}
