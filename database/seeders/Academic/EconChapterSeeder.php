<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 63, 'course_id' => 17, 'name' => 'Basics of Economics', 'order_index' => 1, 'description' => 'Definition, scope, scarcity, choice, economic systems, and circular flow model.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 64, 'course_id' => 17, 'name' => 'Theory of Demand and Supply', 'order_index' => 2, 'description' => 'Demand, supply, market equilibrium, and elasticity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 65, 'course_id' => 17, 'name' => 'Theory of Consumer Behavior', 'order_index' => 3, 'description' => 'Consumer preferences, cardinal and ordinal utility theories.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 66, 'course_id' => 17, 'name' => 'Theory of Production and Cost', 'order_index' => 4, 'description' => 'Production function, costs, and economies of scale.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 67, 'course_id' => 17, 'name' => 'Market Structure', 'order_index' => 5, 'description' => 'Perfect competition, monopoly, monopolistic competition, and oligopoly.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 68, 'course_id' => 17, 'name' => 'Fundamental Concepts of Macroeconomics', 'order_index' => 6, 'description' => 'Macro goals, national income accounting, unemployment and inflation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
