<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DevUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = 'Password123!';

        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin User',
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'planner@example.com'], [
            'name' => 'Planner User',
            'password' => Hash::make($password),
            'role' => 'planner',
        ]);

        User::updateOrCreate(['email' => 'vendor@example.com'], [
            'name' => 'Vendor User',
            'password' => Hash::make($password),
            'role' => 'vendor',
        ]);

        User::updateOrCreate(['email' => 'guest@example.com'], [
            'name' => 'Guest User',
            'password' => Hash::make($password),
            'role' => 'guest',
        ]);
    }
}
