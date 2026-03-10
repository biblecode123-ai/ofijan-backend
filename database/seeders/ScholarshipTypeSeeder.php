<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ScholarshipType;

class ScholarshipTypeSeeder extends Seeder
{
    public function run()
    {
        $types = [
            ['name' => 'Academic Scholarship'],
            ['name' => 'Athletic Scholarship'],
            ['name' => 'Need-Based Scholarship'],
            ['name' => 'International Scholarship'],
            ['name' => 'STEM Scholarship'],
        ];

        foreach ($types as $type) {
            ScholarshipType::create(['name' => $type['name']]);
        }
    }
}
