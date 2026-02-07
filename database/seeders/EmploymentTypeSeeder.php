<?php

namespace Database\Seeders;

use App\Models\EmploymentType;
use Illuminate\Database\Seeder;

class EmploymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Full-time',
                'description' => 'Regular full-time employee',
            ],
            [
                'name' => 'Part-time',
                'description' => 'Part-time employee',
            ],
            [
                'name' => 'Non-staff',
                'description' => 'Contractor or non-staff member',
            ],
        ];

        foreach ($types as $type) {
            EmploymentType::firstOrCreate(
                ['name' => $type['name']],
                $type
            );
        }
    }
}
