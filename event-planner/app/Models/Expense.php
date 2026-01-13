<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'event_id', 'budget_id', 'vendor_id', 'amount', 'description', 'expense_date', 'receipt_path'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
