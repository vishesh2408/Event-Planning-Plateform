<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Users in database:\n";
echo str_repeat('-', 80) . "\n";

$users = App\Models\User::all();

if ($users->isEmpty()) {
    echo "No users found.\n";
} else {
    foreach ($users as $user) {
        echo sprintf("ID: %d | Name: %s | Email: %s | Role: %s\n", 
            $user->id, 
            $user->name, 
            $user->email, 
            $user->role ?? 'none'
        );
    }
}

echo str_repeat('-', 80) . "\n";
echo "Total users: " . $users->count() . "\n";
