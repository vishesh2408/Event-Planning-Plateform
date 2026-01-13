<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'date',
        'event_date',
        'location',
        'budget',
        'seating_capacity',
        'vendor_id',
        'type',
        'start_time',
        'end_time',
        'total_cost',
    ];

    protected $casts = [
        'date' => 'date',
        'event_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'seating_capacity' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Vendor::class);
    }

    public function guests()
    {
        return $this->hasMany(\App\Models\Guest::class);
    }

    public function timelines()
    {
        return $this->hasMany(\App\Models\Timeline::class);
    }

    public function budgets()
    {
        return $this->hasMany(\App\Models\Budget::class);
    }

    public function expenses()
    {
        return $this->hasMany(\App\Models\Expense::class);
    }

    public function communications()
    {
        return $this->hasMany(\App\Models\Communication::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(\App\Models\Table::class);
    }

}

