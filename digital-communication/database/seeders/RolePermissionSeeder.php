<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User Management
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'approve-users',
            
            // Resident Management
            'view-residents',
            'create-residents',
            'edit-residents',
            'delete-residents',
            'approve-residents',
            
            // Leader Management
            'view-leaders',
            'create-leaders',
            'edit-leaders',
            'delete-leaders',
            'assign-leaders',
            
            // Problem Reports
            'view-reports',
            'create-reports',
            'edit-reports',
            'delete-reports',
            'resolve-reports',
            'escalate-reports',
            
            // Announcements
            'view-announcements',
            'create-announcements',
            'edit-announcements',
            'delete-announcements',
            'send-announcements',
            
            // Ideas/Suggestions
            'view-ideas',
            'create-ideas',
            'edit-ideas',
            'delete-ideas',
            'approve-ideas',
            
            // System Settings
            'view-settings',
            'edit-settings',
            'system-admin',
            
            // Analytics & Reports
            'view-analytics',
            'export-data',
            
            // Location Management
            'view-locations',
            'edit-locations',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // Super Admin Role
        $superAdmin = Role::create(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // District Leader Role
        $districtLeader = Role::create(['name' => 'district-leader']);
        $districtLeader->givePermissionTo([
            'view-residents',
            'approve-residents',
            'view-leaders',
            'view-reports',
            'resolve-reports',
            'escalate-reports',
            'view-announcements',
            'create-announcements',
            'edit-announcements',
            'send-announcements',
            'view-ideas',
            'approve-ideas',
            'view-analytics',
            'view-locations',
        ]);

        // Sector Leader Role
        $sectorLeader = Role::create(['name' => 'sector-leader']);
        $sectorLeader->givePermissionTo([
            'view-residents',
            'approve-residents',
            'view-leaders',
            'view-reports',
            'resolve-reports',
            'escalate-reports',
            'view-announcements',
            'create-announcements',
            'edit-announcements',
            'send-announcements',
            'view-ideas',
            'approve-ideas',
            'view-analytics',
            'view-locations',
        ]);

        // Cell Leader Role
        $cellLeader = Role::create(['name' => 'cell-leader']);
        $cellLeader->givePermissionTo([
            'view-residents',
            'approve-residents',
            'view-leaders',
            'view-reports',
            'resolve-reports',
            'escalate-reports',
            'view-announcements',
            'create-announcements',
            'edit-announcements',
            'send-announcements',
            'view-ideas',
            'approve-ideas',
            'view-analytics',
            'view-locations',
        ]);

        // Village Leader Role
        $villageLeader = Role::create(['name' => 'village-leader']);
        $villageLeader->givePermissionTo([
            'view-residents',
            'approve-residents',
            'view-reports',
            'resolve-reports',
            'escalate-reports',
            'view-announcements',
            'create-announcements',
            'edit-announcements',
            'send-announcements',
            'view-ideas',
            'approve-ideas',
            'view-analytics',
            'view-locations',
        ]);

        // Resident Role
        $resident = Role::create(['name' => 'resident']);
        $resident->givePermissionTo([
            'create-reports',
            'view-reports',
            'create-ideas',
            'view-ideas',
            'view-announcements',
        ]);

        $this->command->info('Roles and permissions created successfully!');
        $this->command->info('Roles created: Super Admin, District Leader, Sector Leader, Cell Leader, Village Leader, Resident');
    }
}
