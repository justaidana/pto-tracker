<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the superadmin user (platform-wide, no organization)
        User::firstOrCreate(
            ['email' => 'superadmin@restora.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('superadmin123'),
                'role' => 'superadmin',
                'organization_id' => null, // Superadmin has no org
                'email_verified_at' => now(),
                'invitation_accepted_at' => now(),
            ]
        );
    }
}
