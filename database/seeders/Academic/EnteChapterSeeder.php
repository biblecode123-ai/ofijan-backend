<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnteChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 88, 'course_id' => 22, 'name' => 'The Nature of Entrepreneurship', 'order_index' => 1, 'description' => 'Historical origin, definitions, types, roles, mindset, creativity, and innovation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 89, 'course_id' => 22, 'name' => 'Business Planning', 'order_index' => 2, 'description' => 'Business plan components and feasibility analysis.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 90, 'course_id' => 22, 'name' => 'New Venture Creation', 'order_index' => 3, 'description' => 'Forms of ownership, financing, and legal/regulatory frameworks.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 91, 'course_id' => 22, 'name' => 'Product/Service Development', 'order_index' => 4, 'description' => 'Product life cycle and new product development process.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 92, 'course_id' => 22, 'name' => 'Marketing the New Venture', 'order_index' => 5, 'description' => 'Marketing mix (4 Ps) and market segmentation/targeting.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 93, 'course_id' => 22, 'name' => 'Business Growth and Transition Strategies', 'order_index' => 6, 'description' => 'Growth strategies and managing transitions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 94, 'course_id' => 22, 'name' => 'Business Ethics and Social Responsibility', 'order_index' => 7, 'description' => 'Business ethics and corporate social responsibility.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
