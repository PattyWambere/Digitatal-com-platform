<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateTestUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:test-user {role}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test user with a specific role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $role = $this->argument('role');
        
        // Validate role
        $validRoles = ['super-admin', 'district-leader', 'sector-leader', 'cell-leader', 'village-leader', 'resident'];
        
        if (!in_array($role, $validRoles)) {
            $this->error("Invalid role. Valid roles are: " . implode(', ', $validRoles));
            return 1;
        }

        // Create user
        $user = User::create([
            'name' => ucfirst(str_replace('-', ' ', $role)) . ' User',
            'email' => $role . '@example.com',
            'password' => Hash::make('password'),
        ]);

        // Assign role
        $user->assignRole($role);

        $this->info("Test user created successfully!");
        $this->info("Email: {$user->email}");
        $this->info("Password: password");
        $this->info("Role: {$role}");

        return 0;
    }
}
