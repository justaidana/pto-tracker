<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organization;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the default organization for existing data
        Organization::create([
            'name' => 'People Powered',
            'slug' => 'people-powered',
            'domain' => 'people-powered',
            'status' => 'active',
            'settings' => [
                'timezone' => 'UTC',
                'date_format' => 'Y-m-d',
            ],
        ]);
    }
}
