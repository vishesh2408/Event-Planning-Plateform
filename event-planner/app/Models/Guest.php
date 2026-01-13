<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = ['event_id','name','email','token'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function rsvps()
    {
        return $this->hasMany(Rsvp::class);
    }

    public function rsvp()
    {
        return $this->hasOne(Rsvp::class);
    }

    public function tableGuest()
    {
        return $this->hasOne(TableGuest::class);
    }

    protected static function booted()
    {
        static::creating(function ($guest) {
            if (empty($guest->token)) {
                $guest->token = Str::random(32);
            }
        });
    }
}

