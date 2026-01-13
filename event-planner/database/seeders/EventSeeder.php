<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $planner = User::where('role', 'planner')->first();
        $vendor = Vendor::first();

        if (! $planner) {
            $planner = User::factory()->create(['role' => 'planner', 'email' => 'auto-planner@example.com']);
        }

        if (! $vendor) {
            $vendor = Vendor::create(['name' => 'Default Vendor', 'service_type' => 'general', 'vendor_secret' => \Illuminate\Support\Str::random(40)]);
        }

        Event::create([
            'user_id' => $planner->id,
            'title' => 'Sample Gala',
            'date' => Carbon::now()->addWeeks(2)->toDateString(),
            'event_date' => Carbon::now()->addWeeks(2)->toDateString(),
            'location' => 'Main Hall',
            'budget' => 5000,
            'vendor_id' => $vendor->id,
            'type' => 'gala',
            'start_time' => Carbon::now()->addWeeks(2)->setTime(18,0),
            'end_time' => Carbon::now()->addWeeks(2)->setTime(23,0),
            'total_cost' => 3000,
        ]);
    }
}
