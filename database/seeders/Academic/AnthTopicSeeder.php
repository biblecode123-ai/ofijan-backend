<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnthTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Unit 1 - chapter_id 1
            ['id' => 1001, 'topic_name' => 'Definition, Scope and Subject Matter of Anthropology', 'chapter_id' => 1, 'course_id' => 9, 'description' => 'Concepts, historical development and scope of anthropology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1002, 'topic_name' => 'Sub-fields of Anthropology', 'chapter_id' => 1, 'course_id' => 9, 'description' => 'Physical, archaeological, linguistic and socio-cultural anthropology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1003, 'topic_name' => 'Unique (Basic) Features of Anthropology', 'chapter_id' => 1, 'course_id' => 9, 'description' => 'Holistic, relativistic and comparative approach of anthropology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1004, 'topic_name' => 'Misconceptions about Anthropology', 'chapter_id' => 1, 'course_id' => 9, 'description' => 'Common misconceptions held about the discipline.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1005, 'topic_name' => 'Relationship between Anthropology and Other Disciplines', 'chapter_id' => 1, 'course_id' => 9, 'description' => 'Overlaps and distinctions with other social sciences.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1006, 'topic_name' => 'Contributions of Anthropology', 'chapter_id' => 1, 'course_id' => 9, 'description' => 'Benefits of studying anthropology for understanding humanity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 2 - chapter_id 2
            ['id' => 1007, 'topic_name' => 'Conceptualizing Culture: What Culture Is and What Culture Isn\'t', 'chapter_id' => 2, 'course_id' => 9, 'description' => 'Definition and conceptualization of culture in anthropology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1008, 'topic_name' => 'Characteristic Features of Culture', 'chapter_id' => 2, 'course_id' => 9, 'description' => 'Key characteristics that define human culture.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1009, 'topic_name' => 'Aspects/Elements of Culture', 'chapter_id' => 2, 'course_id' => 9, 'description' => 'Material and non-material aspects of culture.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1010, 'topic_name' => 'Cultural Unity and Variations', 'chapter_id' => 2, 'course_id' => 9, 'description' => 'Cultural universals, generalities and particularities.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1011, 'topic_name' => 'Evaluating Cultural Differences', 'chapter_id' => 2, 'course_id' => 9, 'description' => 'Ethnocentrism, cultural relativism and universal human rights.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1012, 'topic_name' => 'Culture Change', 'chapter_id' => 2, 'course_id' => 9, 'description' => 'Mechanisms and processes of cultural change.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1013, 'topic_name' => 'Marriage, Family and Kinship', 'chapter_id' => 2, 'course_id' => 9, 'description' => 'Forms of marriage, family structures and kinship systems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 3 - chapter_id 3
            ['id' => 1014, 'topic_name' => 'Human Beings and Being Human', 'chapter_id' => 3, 'course_id' => 9, 'description' => 'What makes us human from anthropological perspective.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1015, 'topic_name' => 'Origin of Modern Human Species', 'chapter_id' => 3, 'course_id' => 9, 'description' => 'Evolutionary origins of Homo sapiens.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1016, 'topic_name' => 'Human Physical Variation', 'chapter_id' => 3, 'course_id' => 9, 'description' => 'Biological and physical diversity among human populations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1017, 'topic_name' => 'Human Races: History of Racial Typing', 'chapter_id' => 3, 'course_id' => 9, 'description' => 'Historical attempts to classify humans into races.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1018, 'topic_name' => 'Race is Arbitrary', 'chapter_id' => 3, 'course_id' => 9, 'description' => 'Biological evidence showing race is not a valid scientific concept.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1019, 'topic_name' => 'Human Cultural Diversity', 'chapter_id' => 3, 'course_id' => 9, 'description' => 'Sources and expressions of cultural variation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1020, 'topic_name' => 'Culture Area and Cultural Contact in Ethiopia', 'chapter_id' => 3, 'course_id' => 9, 'description' => 'Ethiopian culture areas and historical inter-group relations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 4 - chapter_id 4
            ['id' => 1021, 'topic_name' => 'Definition of Concepts', 'chapter_id' => 4, 'course_id' => 9, 'description' => 'Key concepts related to marginalization and vulnerability.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1022, 'topic_name' => 'Gender-Based Marginalization', 'chapter_id' => 4, 'course_id' => 9, 'description' => 'Forms of gender-based discrimination and harmful practices.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1023, 'topic_name' => 'Marginalized Occupational Groups', 'chapter_id' => 4, 'course_id' => 9, 'description' => 'Occupational groups subjected to social exclusion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1024, 'topic_name' => 'Age-Based Vulnerability', 'chapter_id' => 4, 'course_id' => 9, 'description' => 'Vulnerability of children, elderly and age-based discrimination.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1025, 'topic_name' => 'Religious and Ethnic Minorities', 'chapter_id' => 4, 'course_id' => 9, 'description' => 'Marginalization of religious and ethnic minority groups.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1026, 'topic_name' => 'Human Rights Approaches and Inclusiveness', 'chapter_id' => 4, 'course_id' => 9, 'description' => 'Anthropological perspectives on human rights and inclusion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 5 - chapter_id 5
            ['id' => 1027, 'topic_name' => 'Identity, Ethnicity and Race', 'chapter_id' => 5, 'course_id' => 9, 'description' => 'Conceptual distinctions between identity, ethnicity and race.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1028, 'topic_name' => 'Conceptualizing Ethnicity', 'chapter_id' => 5, 'course_id' => 9, 'description' => 'Anthropological understanding of ethnicity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1029, 'topic_name' => 'Ethnic Groups and Ethnic Identity', 'chapter_id' => 5, 'course_id' => 9, 'description' => 'Formation and maintenance of ethnic groups and identities.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1030, 'topic_name' => 'Race as a Social Construction', 'chapter_id' => 5, 'course_id' => 9, 'description' => 'How race is constructed socially rather than biologically.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1031, 'topic_name' => 'Theories of Ethnicity', 'chapter_id' => 5, 'course_id' => 9, 'description' => 'Primordialism, instrumentalism and social constructivism.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 6 - chapter_id 6
            ['id' => 1032, 'topic_name' => 'Indigenous and Local Governance', 'chapter_id' => 6, 'course_id' => 9, 'description' => 'Customary governance systems and local institutions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1033, 'topic_name' => 'Intra and Inter-Ethnic Conflict Resolution Institutions', 'chapter_id' => 6, 'course_id' => 9, 'description' => 'Traditional institutions for resolving conflicts within and between groups.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1034, 'topic_name' => 'Inter-Ethnic Conflict Resolution', 'chapter_id' => 6, 'course_id' => 9, 'description' => 'Mechanisms and processes for resolving inter-ethnic conflicts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1035, 'topic_name' => 'Women\'s Role in Conflict Resolution and Peacemaking', 'chapter_id' => 6, 'course_id' => 9, 'description' => 'The role of women in traditional peacemaking processes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1036, 'topic_name' => 'Legal Pluralism', 'chapter_id' => 6, 'course_id' => 9, 'description' => 'Interrelations between customary, religious and state legal systems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 7 - chapter_id 7
            ['id' => 1037, 'topic_name' => 'Definition of Concepts', 'chapter_id' => 7, 'course_id' => 9, 'description' => 'Key concepts in indigenous knowledge systems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1038, 'topic_name' => 'Significance of Indigenous Knowledge', 'chapter_id' => 7, 'course_id' => 9, 'description' => 'Importance and value of indigenous knowledge.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1039, 'topic_name' => 'Indigenous Knowledge and Development', 'chapter_id' => 7, 'course_id' => 9, 'description' => 'Role of indigenous knowledge in sustainable development.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1040, 'topic_name' => 'Preservation, Challenges and Limitations of IK', 'chapter_id' => 7, 'course_id' => 9, 'description' => 'Efforts to preserve IK and challenges it faces.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1041, 'topic_name' => 'Erosion of Indigenous Knowledge Systems', 'chapter_id' => 7, 'course_id' => 9, 'description' => 'Factors contributing to the erosion of indigenous knowledge.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
