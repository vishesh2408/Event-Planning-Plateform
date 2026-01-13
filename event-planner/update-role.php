<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = 'vendor@example.com';
$user = App\Models\User::where('email', $email)->first();

if ($user) {
    $oldRole = $user->role;
    $user->password = Illuminate\Support\Facades\Hash::make('vendor1234');
    $user->save();
    
    echo "✓ Updated user role:\n";
    echo "  Email: {$user->email}\n";
    echo "  Name: {$user->name}\n";
    echo "  Old Role: {$oldRole}\n";
    echo "  New Role: {$user->role}\n";
    echo "  Password: Updated to vendor1234\n";
} else {
    echo "✗ User not found with email: {$email}\n";
}
