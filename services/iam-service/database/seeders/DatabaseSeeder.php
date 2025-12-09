<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;               // <-- add this
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Create Roles ---
        $superAdminRole = Role::create([
            'id' => (string) Str::uuid(),
            'name' => 'super_admin',
            'description' => 'Full platform access',
        ]);

        $doctorRole = Role::create([
            'id' => (string) Str::uuid(),
            'name' => 'doctor',
            'description' => 'Healthcare provider',
        ]);

        $patientRole = Role::create([
            'id' => (string) Str::uuid(),
            'name' => 'patient',
            'description' => 'End user / patient',
        ]);

        // --- Create Permissions ---
        $manageUsers = Permission::create([
            'id' => (string) Str::uuid(),
            'name' => 'manage_users',
            'description' => 'Create/Update/Delete users',
        ]);

        $viewAppointments = Permission::create([
            'id' => (string) Str::uuid(),
            'name' => 'view_appointments',
            'description' => 'View appointments',
        ]);

        $manageAppointments = Permission::create([
            'id' => (string) Str::uuid(),
            'name' => 'manage_appointments',
            'description' => 'Manage appointments',
        ]);

        // --- Attach permissions to roles (role_permission pivot) ---
        $superAdminRole->permissions()->attach([
            $manageUsers->id,
            $viewAppointments->id,
            $manageAppointments->id,
        ]);

        $doctorRole->permissions()->attach([
            $viewAppointments->id,
            $manageAppointments->id,
        ]);

        $patientRole->permissions()->attach([
            $viewAppointments->id,
        ]);

        // --- Create Super Admin User ---
        $admin = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'phone' => '+85512345678',
            'password' => Hash::make('password123'), // change later
            'status' => 'active',
            'email_verified_at' => Carbon::now(),     // <-- fixed
        ]);

        // --- Attach role to user (user_role pivot) ---
        $admin->roles()->attach($superAdminRole->id);
    }
}
