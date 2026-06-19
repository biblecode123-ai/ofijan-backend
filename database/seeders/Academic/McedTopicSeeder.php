<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class McedTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 77 (Understanding Civics, Ethics and Morality)
            ['id' => 6114, 'topic_name' => 'Defining Civics, Ethics and Morality', 'chapter_id' => 77, 'course_id' => 20, 'description' => 'Meaning of civics, citizenship, ethics, morality; relationship and differences between morality and law.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6115, 'topic_name' => 'Goals and Rationale of Civics and Ethics', 'chapter_id' => 77, 'course_id' => 20, 'description' => 'Educating competent, responsible citizens; promoting public interest and democratic values.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 78 (Approaches to Ethics)
            ['id' => 6116, 'topic_name' => 'Teleological (Consequentialist) Ethics', 'chapter_id' => 78, 'course_id' => 20, 'description' => 'Egoism (ethical and psychological) and Utilitarianism (act and rule).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6117, 'topic_name' => 'Deontological (Non-Consequentialist) Ethics', 'chapter_id' => 78, 'course_id' => 20, 'description' => 'Kant\'s categorical imperative, divine command theory, and rights theory.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6118, 'topic_name' => 'Virtue Ethics', 'chapter_id' => 78, 'course_id' => 20, 'description' => 'Aristotle\'s Nicomachean Ethics and the concept of the Golden Mean.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 79 (Ethical Decision-Making and Dilemmas)
            ['id' => 6119, 'topic_name' => 'Ethical Dilemmas', 'chapter_id' => 79, 'course_id' => 20, 'description' => 'Conflicts of moral duties and obligations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6120, 'topic_name' => 'Ethical Decision-Making Frameworks', 'chapter_id' => 79, 'course_id' => 20, 'description' => 'Step-by-step reasoning process for resolving ethical dilemmas.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 80 (State, Government and Citizenship)
            ['id' => 6121, 'topic_name' => 'State and Sovereignty', 'chapter_id' => 80, 'course_id' => 20, 'description' => 'Elements of a state and theories of state origin.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6122, 'topic_name' => 'Systems of Government', 'chapter_id' => 80, 'course_id' => 20, 'description' => 'Forms (monarchy, oligarchy, democracy) and structural types (unitary, federal).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6123, 'topic_name' => 'Citizenship and Engagement', 'chapter_id' => 80, 'course_id' => 20, 'description' => 'Acquisition and loss of citizenship; rights, duties, and obligations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 81 (Constitution, Constitutionalism and Democracy)
            ['id' => 6124, 'topic_name' => 'Constitution and Constitutionalism', 'chapter_id' => 81, 'course_id' => 20, 'description' => 'Definition, types, functions of constitutions; principles of constitutionalism.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6125, 'topic_name' => 'Principles and Values of Democracy', 'chapter_id' => 81, 'course_id' => 20, 'description' => 'Popular sovereignty, political equality, liberty, and majority rule with minority rights.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 82 (Human Rights)
            ['id' => 6126, 'topic_name' => 'Human Rights Concept', 'chapter_id' => 82, 'course_id' => 20, 'description' => 'Nature, features (universality, inalienability), and historical evolution.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6127, 'topic_name' => 'Generations of Human Rights', 'chapter_id' => 82, 'course_id' => 20, 'description' => 'First (civil/political), second (economic/social/cultural), and third (solidarity) generations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6128, 'topic_name' => 'Human Rights in Ethiopia', 'chapter_id' => 82, 'course_id' => 20, 'description' => 'Human rights provisions in the FDRE Constitution.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
