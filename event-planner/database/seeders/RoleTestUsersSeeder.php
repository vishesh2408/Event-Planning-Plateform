<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RoleTestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Password for all test users: "password"
        $users = [
            ['name' => 'Admin User',   'email' => 'admin@example.com',   'role' => 'admin'],
            ['name' => 'Planner User', 'email' => 'planner@example.com', 'role' => 'planner'],
            ['name' => 'Vendor User',  'email' => 'vendor@example.com',  'role' => 'vendor'],
            ['name' => 'Guest User',   'email' => 'guest@example.com',   'role' => 'guest'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'password' => Hash::make('password'),
                    'role' => $u['role'],
                ]
            );
        }
    }
}
