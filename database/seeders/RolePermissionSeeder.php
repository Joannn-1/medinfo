<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        // Create permissions for doctors
        $permissions = [
            // Doctor permissions
            'create-doctor',
            'read-doctor',
            'update-doctor',
            'delete-doctor',
            // Room permissions
            'create-room',
            'read-room',
            'update-room',
            'delete-room',
            // Appointment permissions
            'create-appointment',
            'read-appointment',
            'update-appointment',
            'delete-appointment',
            // Status permissions
            'toggle-doctor-status',
            'toggle-room-status',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $staffRole = Role::firstOrCreate(['name' => 'Staff']);
        $publicRole = Role::firstOrCreate(['name' => 'Public']);

        // Assign permissions to Super Admin (All permissions)
        $superAdminRole->syncPermissions($permissions);

        // Assign permissions to Staff
        $staffPermissions = [
            'read-doctor',
            'read-room',
            'read-appointment',
            'update-appointment',
            'toggle-doctor-status',
            'toggle-room-status',
        ];
        $staffRole->syncPermissions($staffPermissions);

        // Public has no permissions (read-only from frontend)
        $publicRole->syncPermissions([]);

        // Create a super admin user for testing
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@medinfo.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password123')
            ]
        );
        $superAdmin->assignRole('Super Admin');

        // Create a staff user for testing
        $staff = User::firstOrCreate(
            ['email' => 'staff@medinfo.com'],
            [
                'name' => 'Staff User',
                'password' => bcrypt('password123')
            ]
        );
        $staff->assignRole('Staff');
    }
}
