<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Roles
        $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
        $employeeRole = Role::firstOrCreate(['slug' => 'employee'], ['name' => 'Employee']);
        $userRole = Role::firstOrCreate(['slug' => 'user'], ['name' => 'User']);

        // 2. Create Permissions
        // "Allow admin with edit_users to view, edit, change password, delete any users."
        $pEditUsers = Permission::firstOrCreate(['slug' => 'edit_users'], ['name' => 'Edit Users']);
        // "Make another role Employee that able to edit general user information only."
        $pEditGeneralInfo = Permission::firstOrCreate(['slug' => 'edit_general_info'], ['name' => 'Edit General User Info']);
        
        // Roles CRUD permissions (as per Lab 5/2)
        $pManageRoles = Permission::firstOrCreate(['slug' => 'manage_roles'], ['name' => 'Manage Roles']);

        // 3. Assign Permissions to Roles
        // Admin gets everything (via logic or explicit assignment. Let's assign explicitly for completeness)
        $adminRole->permissions()->syncWithoutDetaching([$pEditUsers->id, $pManageRoles->id, $pEditGeneralInfo->id]);
        
        // Employee gets limited access
        $employeeRole->permissions()->syncWithoutDetaching([$pEditGeneralInfo->id]);

        // 4. Update Existing Users or Create Test Users
        // Make sure there is an Admin User
        $adminUser = User::where('email', 'admin@example.com')->first();
        if (!$adminUser) {
            $adminUser = User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'role_id' => $adminRole->id,
                'security_question' => 'Q?',
                'security_answer' => 'A',
            ]);
        } else {
            $adminUser->update(['role_id' => $adminRole->id, 'is_admin' => true]);
        }

        // Create an Employee User
        $empUser = User::where('email', 'employee@example.com')->first();
        if (!$empUser) {
            User::create([
                'name' => 'Employee User',
                'email' => 'employee@example.com',
                'password' => Hash::make('password'),
                'is_admin' => false, // Not a super admin, but has Role Employee
                'role_id' => $employeeRole->id,
                'security_question' => 'Q?',
                'security_answer' => 'A',
            ]);
        } else {
            $empUser->update(['role_id' => $employeeRole->id]);
        }
    }
}
