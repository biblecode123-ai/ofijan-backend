<?php

namespace Database\Seeders\System;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TemplateCategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'name' => 'Business', 'slug' => 'business', 'description' => 'Professional business presentation templates', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
            ['id' => '2', 'name' => 'Education', 'slug' => 'education', 'description' => 'Educational and academic presentation templates', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
            ['id' => '3', 'name' => 'Marketing', 'slug' => 'marketing', 'description' => 'Marketing and sales presentation templates', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
            ['id' => '4', 'name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech and startup presentation templates', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
            ['id' => '5', 'name' => 'Creative', 'slug' => 'creative', 'description' => 'Creative and artistic presentation templates', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
            ['id' => '6', 'name' => 'Finance', 'slug' => 'finance', 'description' => 'Financial and investment presentation templates', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04'],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
<<<<<<< HEAD
            DB::table('template_categories')->insert($chunk);
=======
            DB::table('template_categories')->insertOrIgnore($chunk);
>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
        }
        $this->command->info("Seeded " . count($data) . " records into 'template_categories'.");
    }
}
