<?php

namespace Database\Seeders;

use App\Models\Priority;
use Illuminate\Database\Seeder;

class PrioritySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Low', 'description' => 'Tidak mendesak', 'sla_hours' => 72, 'sort_order' => 10, 'is_active' => true],
            ['name' => 'Medium', 'description' => 'Normal', 'sla_hours' => 24, 'sort_order' => 20, 'is_active' => true],
            ['name' => 'High', 'description' => 'Mendesak', 'sla_hours' => 8, 'sort_order' => 30, 'is_active' => true],
            ['name' => 'Critical', 'description' => 'Sangat mendesak', 'sla_hours' => 4, 'sort_order' => 40, 'is_active' => true],
        ] as $priority) {
            Priority::create($priority);
        }
    }
}