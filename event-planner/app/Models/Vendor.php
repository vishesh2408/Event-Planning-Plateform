<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'service_type', 'cost', 'notes', 'vendor_secret', 'previous_vendor_secret', 'previous_vendor_secret_expires_at'];

    protected $casts = [
        'previous_vendor_secret_expires_at' => 'datetime',
    ];

    public function events(){
        return $this->hasMany(\App\Models\Event::class);
    }

    public function ratings()
    {
        return $this->hasMany(\App\Models\VendorRating::class);
    }

    /**
     * Average rating helper
     */
    public function averageRating()
    {
        return $this->ratings()->avg('rating') ?: 0;
    }
}
