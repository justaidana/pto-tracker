<?php

namespace Database\Seeders;

use App\Models\PtoType;
use Illuminate\Database\Seeder;

class PtoTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Vacation', 'description' => 'Annual vacation time'],
            ['name' => 'Floating Holiday', 'description' => 'Flexible holiday time'],
            ['name' => 'Maternity Leave', 'description' => 'Leave for new mothers'],
            ['name' => 'Bereavement', 'description' => 'Leave for family loss'],
            ['name' => 'Disability Leave', 'description' => 'Leave due to disability'],
            ['name' => 'Jury Duty', 'description' => 'Leave for jury service'],
            ['name' => 'Parental Leave', 'description' => 'Leave for new parents'],
            ['name' => 'Presentation Delivery', 'description' => 'Time for delivering presentations'],
            ['name' => 'Presentation Preparation', 'description' => 'Time for preparing presentations'],
            ['name' => 'Sabbatical Leave', 'description' => 'Extended leave for personal growth'],
            ['name' => 'Sick Time', 'description' => 'Time off for illness'],
            ['name' => 'Unpaid Leave', 'description' => 'Unpaid time off'],
        ];

        foreach ($types as $type) {
            PtoType::firstOrCreate(
                ['name' => $type['name']],
                array_merge($type, ['is_system' => true])
            );
        }
    }
}
