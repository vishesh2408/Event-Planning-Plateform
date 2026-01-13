<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TableGuest extends Model
{
    use HasFactory;

    protected $fillable = ['table_id', 'guest_id', 'seat_number'];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }
}
