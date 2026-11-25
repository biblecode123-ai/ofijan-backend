<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class McedChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 77, 'course_id' => 20, 'name' => 'Understanding Civics, Ethics and Morality', 'order_index' => 1, 'description' => 'Definitions, relationships, and goals of civics, ethics, and morality.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 78, 'course_id' => 20, 'name' => 'Approaches to Ethics (Normative Theories)', 'order_index' => 2, 'description' => 'Teleological, deontological, and virtue ethics frameworks.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 79, 'course_id' => 20, 'name' => 'Ethical Decision-Making and Dilemmas', 'order_index' => 3, 'description' => 'Ethical dilemmas and step-by-step decision-making frameworks.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 80, 'course_id' => 20, 'name' => 'State, Government and Citizenship', 'order_index' => 4, 'description' => 'State and sovereignty, systems of government, and citizenship engagement.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 81, 'course_id' => 20, 'name' => 'Constitution, Constitutionalism and Democracy', 'order_index' => 5, 'description' => 'Constitutions, constitutionalism principles, and democratic values.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 82, 'course_id' => 20, 'name' => 'Human Rights: Frameworks and Perspectives', 'order_index' => 6, 'description' => 'Human rights concepts, generations of rights, and human rights in Ethiopia.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
