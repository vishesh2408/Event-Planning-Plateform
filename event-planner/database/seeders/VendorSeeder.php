<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
    Vendor::create(['name' => 'Acme Catering', 'service_type' => 'catering', 'email' => 'catering@example.com', 'phone' => '555-0100', 'vendor_secret' => \Illuminate\Support\Str::random(40)]);
    Vendor::create(['name' => 'Decor Plus', 'service_type' => 'decor', 'email' => 'decor@example.com', 'phone' => '555-0101', 'vendor_secret' => \Illuminate\Support\Str::random(40)]);
    Vendor::create(['name' => 'SoundWorks', 'service_type' => 'sound', 'email' => 'sound@example.com', 'phone' => '555-0102', 'vendor_secret' => \Illuminate\Support\Str::random(40)]);
    }
}
