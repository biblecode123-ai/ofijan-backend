<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class McedSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 77 - Topic 6114 (Defining Civics, Ethics and Morality)
            ['id' => 1373, 'topic_id' => 6114, 'name' => 'Civics, Citizenship, Ethics, and Morality Defined', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1374, 'topic_id' => 6114, 'name' => 'Relationship and Differences Between Morality and Law', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 77 - Topic 6115 (Goals and Rationale)
            ['id' => 1375, 'topic_id' => 6115, 'name' => 'Educating Competent, Responsible, and Active Citizens', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1376, 'topic_id' => 6115, 'name' => 'Promoting Public Interest and Democratic Values', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 78 - Topic 6116 (Teleological Ethics)
            ['id' => 1377, 'topic_id' => 6116, 'name' => 'Egoism (Ethical and Psychological Egoism)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1378, 'topic_id' => 6116, 'name' => 'Utilitarianism (Act-Utilitarianism and Rule-Utilitarianism)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 78 - Topic 6117 (Deontological Ethics)
            ['id' => 1379, 'topic_id' => 6117, 'name' => "Kant's Categorical Imperative (Duty-Based Ethics)", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1380, 'topic_id' => 6117, 'name' => 'Divine Command Theory', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1381, 'topic_id' => 6117, 'name' => 'Rights Theory', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 78 - Topic 6118 (Virtue Ethics)
            ['id' => 1382, 'topic_id' => 6118, 'name' => "Aristotle's Nicomachean Ethics", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1383, 'topic_id' => 6118, 'name' => 'Concept of the Golden Mean', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 79 - Topic 6119 (Ethical Dilemmas)
            ['id' => 1384, 'topic_id' => 6119, 'name' => 'Conflicts of Moral Duties and Obligations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 79 - Topic 6120 (Ethical Decision-Making Frameworks)
            ['id' => 1385, 'topic_id' => 6120, 'name' => 'Step-by-Step Reasoning Process for Ethical Dilemmas', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 80 - Topic 6121 (State and Sovereignty)
            ['id' => 1386, 'topic_id' => 6121, 'name' => 'Elements of a State (Population, Territory, Government, Sovereignty)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1387, 'topic_id' => 6121, 'name' => 'Theories of State Origin', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 80 - Topic 6122 (Systems of Government)
            ['id' => 1388, 'topic_id' => 6122, 'name' => 'Forms of Government (Monarchy, Oligarchy, Democracy)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1389, 'topic_id' => 6122, 'name' => 'Structural Types (Unitary and Federal Systems)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 80 - Topic 6123 (Citizenship and Engagement)
            ['id' => 1390, 'topic_id' => 6123, 'name' => 'Acquisition and Loss of Citizenship', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1391, 'topic_id' => 6123, 'name' => 'Rights, Duties, and Obligations of Citizens', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 81 - Topic 6124 (Constitution and Constitutionalism)
            ['id' => 1392, 'topic_id' => 6124, 'name' => 'Definition, Types, and Functions of Constitutions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1393, 'topic_id' => 6124, 'name' => 'Principles of Constitutionalism (Limited Government, Rule of Law)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 81 - Topic 6125 (Principles and Values of Democracy)
            ['id' => 1394, 'topic_id' => 6125, 'name' => 'Popular Sovereignty and Political Equality', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1395, 'topic_id' => 6125, 'name' => 'Liberty and Majority Rule with Minority Rights', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 82 - Topic 6126 (Human Rights Concept)
            ['id' => 1396, 'topic_id' => 6126, 'name' => 'Nature, Features (Universality, Inalienability), and Historical Evolution', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 82 - Topic 6127 (Generations of Human Rights)
            ['id' => 1397, 'topic_id' => 6127, 'name' => 'First Generation: Civil and Political Rights', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1398, 'topic_id' => 6127, 'name' => 'Second Generation: Economic, Social, and Cultural Rights', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1399, 'topic_id' => 6127, 'name' => 'Third Generation: Solidarity/Collective Rights', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 82 - Topic 6128 (Human Rights in Ethiopia)
            ['id' => 1400, 'topic_id' => 6128, 'name' => 'Human Rights Provisions in the FDRE Constitution', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
