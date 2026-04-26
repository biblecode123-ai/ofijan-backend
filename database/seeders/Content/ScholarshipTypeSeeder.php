<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use App\Models\ScholarshipType;

class ScholarshipTypeSeeder extends Seeder
{
    public function run()
    {
        $types = [
            ['name' => 'Academic Scholarship', 'type_name' => 'academic'],
            ['name' => 'Athletic Scholarship', 'type_name' => 'athletic'],
            ['name' => 'Need-Based Scholarship', 'type_name' => 'need_based'],
            ['name' => 'International Scholarship', 'type_name' => 'international'],
            ['name' => 'STEM Scholarship', 'type_name' => 'stem'],
        ];

        foreach ($types as $type) {
            ScholarshipType::updateOrCreate(
                ['name' => $type['name']],
                ['type_name' => $type['type_name'], 'is_active' => true]
            );
        }
    }
}
