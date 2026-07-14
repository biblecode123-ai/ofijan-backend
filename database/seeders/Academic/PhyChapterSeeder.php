<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhyChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 25, 'course_id' => 12, 'name' => 'Kinematics and Dynamics of Particles', 'order_index' => 1, 'description' => 'Motion in one and two dimensions, Newton\'s laws, circular motion, work-energy and momentum.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 26, 'course_id' => 12, 'name' => 'Fluid Mechanics', 'order_index' => 2, 'description' => 'Fluid statics and dynamics, Pascal\'s principle, Archimedes\' principle and Bernoulli\'s equation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 27, 'course_id' => 12, 'name' => 'Heat and Thermodynamics', 'order_index' => 3, 'description' => 'Thermal expansion, calorimetry, laws of thermodynamics and heat engines.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 28, 'course_id' => 12, 'name' => 'Oscillations, Waves and Optics', 'order_index' => 4, 'description' => 'Simple harmonic motion, wave motion, reflection, refraction and image formation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 29, 'course_id' => 12, 'name' => 'Electricity and Magnetism', 'order_index' => 5, 'description' => 'Electrostatics, current electricity, circuits and electromagnetism.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 30, 'course_id' => 12, 'name' => 'Cross-Disciplinary Applications of Physics', 'order_index' => 6, 'description' => 'Applications in health, earth sciences, space and electronics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
