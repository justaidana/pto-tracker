<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            OrganizationSeeder::class,  // Create default org first
            SuperAdminSeeder::class,    // Create superadmin (no org)
            EmploymentTypeSeeder::class,
            PtoTypeSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
