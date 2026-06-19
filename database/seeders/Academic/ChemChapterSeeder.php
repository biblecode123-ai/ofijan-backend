<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 42, 'course_id' => 14, 'name' => 'Essential Ideas in Chemistry', 'order_index' => 1, 'description' => 'Fundamental concepts including matter, measurements, and chemical properties.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 43, 'course_id' => 14, 'name' => 'Atoms, Molecules and Ions', 'order_index' => 2, 'description' => 'Atomic theory, atomic structure, periodic table, and chemical bonding.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 44, 'course_id' => 14, 'name' => 'Composition of Substances and Solutions', 'order_index' => 3, 'description' => 'Formula mass, mole concept, and solution concentrations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 45, 'course_id' => 14, 'name' => 'Stoichiometry of Chemical Reactions', 'order_index' => 4, 'description' => 'Balancing equations, classifying reactions, and reaction stoichiometry.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 46, 'course_id' => 14, 'name' => 'Electronic Structure and Periodic Properties', 'order_index' => 5, 'description' => 'Electromagnetic energy, quantum theory, electron configuration, and periodic trends.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 47, 'course_id' => 14, 'name' => 'Chemical Bonding and Molecular Geometry', 'order_index' => 6, 'description' => 'Ionic and covalent bonding, Lewis structures, and VSEPR theory.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 48, 'course_id' => 14, 'name' => 'Chemical Equilibrium', 'order_index' => 7, 'description' => 'Dynamic equilibrium, Le Châtelier\'s principle, and acid-base equilibrium.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 49, 'course_id' => 14, 'name' => 'Basic Concepts of Organic Chemistry', 'order_index' => 8, 'description' => 'Hydrocarbons and functional groups.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
