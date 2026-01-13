<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Setting;

class SystemUserSeeder extends Seeder
{
    public function run()
    {
        $email = env('SYSTEM_USER_EMAIL', 'system@localhost');
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'System', 'password' => bcrypt(\Str::random(32)), 'role' => 'admin']
        );

        // Persist system user id in settings so scheduled jobs can attribute actions
        Setting::setValue('vendors.cleanup.system_user_id', $user->id);
    }
}
