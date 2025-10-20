<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

// Get the first user and assign super-admin role
$user = User::first();
if ($user) {
    $user->assignRole('super-admin');
    echo "Super admin role assigned to user: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
} else {
    echo "No users found\n";
}

echo "Setup complete!\n"; 