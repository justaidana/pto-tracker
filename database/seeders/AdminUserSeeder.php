<?php

namespace Database\Seeders;

use App\Models\EmploymentType;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $fullTimeType = EmploymentType::where('name', 'Full-time')->first();
        $organization = Organization::where('slug', 'people-powered')->first();

        // Admin user (organization admin)
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'organization_id' => $organization?->id,
            'email_verified_at' => now(),
            'invitation_accepted_at' => now(),
        ]);

        // Manager user
        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
            'organization_id' => $organization?->id,
            'employment_type_id' => $fullTimeType?->id,
            'email_verified_at' => now(),
            'invitation_accepted_at' => now(),
        ]);

        // Staff user
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.com',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
            'organization_id' => $organization?->id,
            'employment_type_id' => $fullTimeType?->id,
            'email_verified_at' => now(),
            'invitation_accepted_at' => now(),
        ]);

        // Assign the staff to the manager
        if ($manager && $staff) {
            $staff->selectManager($manager);
        }
    }
}

