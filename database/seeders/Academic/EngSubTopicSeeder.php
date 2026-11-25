<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EngSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // 1.1 Reading and Comprehension (topic_id=3001)
            ['id' => 401, 'topic_id' => 3001, 'name' => 'Life Skills Reading Passage', 'description' => 'Reading passage covering life skills concepts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 402, 'topic_id' => 3001, 'name' => 'Understanding Life Skills Concepts', 'description' => 'Comprehension of key life skills terminology and ideas.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 403, 'topic_id' => 3001, 'name' => 'Importance of Life Skills', 'description' => 'Identifying and explaining the significance of life skills.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.2 Study and Language Skills (topic_id=3002)
            ['id' => 404, 'topic_id' => 3002, 'name' => 'Note-Making Consolidation', 'description' => 'Techniques for effective note-making from texts and lectures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 405, 'topic_id' => 3002, 'name' => 'Active Voice Review', 'description' => 'Review of active voice sentence construction.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 406, 'topic_id' => 3002, 'name' => 'Passive Voice Review', 'description' => 'Review of passive voice formation and usage.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 407, 'topic_id' => 3002, 'name' => 'Active and Passive Voice Applications', 'description' => 'Choosing appropriate voice for different contexts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 1.3 Practical Applications (topic_id=3003)
            ['id' => 408, 'topic_id' => 3003, 'name' => 'Oral Report Presentation', 'description' => 'Delivering effective oral reports.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 409, 'topic_id' => 3003, 'name' => 'Academic Report Writing', 'description' => 'Structuring and writing academic reports.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 410, 'topic_id' => 3003, 'name' => 'Laboratory Report Writing', 'description' => 'Writing clear and structured laboratory reports.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 411, 'topic_id' => 3003, 'name' => 'Accurate Use of Passive Structures', 'description' => 'Correct application of passive voice in formal writing.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.1 Language and Reading Focus (topic_id=3004)
            ['id' => 412, 'topic_id' => 3004, 'name' => 'Reading for Logical Deduction', 'description' => 'Using textual evidence to draw logical conclusions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 413, 'topic_id' => 3004, 'name' => 'Reading for Prediction', 'description' => 'Predicting outcomes and content from textual clues.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 414, 'topic_id' => 3004, 'name' => 'Vocabulary for Inference', 'description' => 'Building vocabulary used in inferential reasoning.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 2.2 Grammar and Structural Focus (topic_id=3005)
            ['id' => 415, 'topic_id' => 3005, 'name' => 'Conditional Sentences Type I', 'description' => 'Real/possible conditionals (if + present, will + base verb).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 416, 'topic_id' => 3005, 'name' => 'Conditional Sentences Type II', 'description' => 'Unreal/hypothetical conditionals (if + past, would + base verb).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 417, 'topic_id' => 3005, 'name' => 'Conditional Sentences Type III', 'description' => 'Unreal past conditionals (if + past perfect, would have + past participle).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 418, 'topic_id' => 3005, 'name' => 'Modal Verbs for Possibility', 'description' => 'Overview of modals expressing degrees of possibility.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 419, 'topic_id' => 3005, 'name' => 'Might', 'description' => 'Modal verb expressing weak possibility.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 420, 'topic_id' => 3005, 'name' => 'Could', 'description' => 'Modal verb expressing moderate possibility or ability.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 421, 'topic_id' => 3005, 'name' => 'Must', 'description' => 'Modal verb expressing strong certainty or necessity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 422, 'topic_id' => 3005, 'name' => 'Can\'t', 'description' => 'Modal verb expressing impossibility or strong negative deduction.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.1 Speaking and Interaction (topic_id=3006)
            ['id' => 423, 'topic_id' => 3006, 'name' => 'Initiating Conversations', 'description' => 'Strategies for starting conversations in various contexts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 424, 'topic_id' => 3006, 'name' => 'Maintaining Conversations', 'description' => 'Techniques for sustaining meaningful conversations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 425, 'topic_id' => 3006, 'name' => 'Closing Conversations', 'description' => 'Polite and appropriate ways to end conversations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 426, 'topic_id' => 3006, 'name' => 'Formal Conversational Expressions', 'description' => 'Language for formal social and professional interactions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 427, 'topic_id' => 3006, 'name' => 'Informal Conversational Expressions', 'description' => 'Casual language for everyday social interactions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 3.2 Listening and Speaking Focus (topic_id=3007)
            ['id' => 428, 'topic_id' => 3007, 'name' => 'Role-Playing Social Situations', 'description' => 'Practicing social interactions through simulated scenarios.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 429, 'topic_id' => 3007, 'name' => 'Listening for Social Language Cues', 'description' => 'Identifying social language signals in spoken discourse.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 430, 'topic_id' => 3007, 'name' => 'Listening for Functional Language Cues', 'description' => 'Recognizing language functions in spoken interactions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.1 Content and Contextual Reading (topic_id=3008)
            ['id' => 431, 'topic_id' => 3008, 'name' => 'Ecological Damage', 'description' => 'Reading about various forms of ecological degradation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 432, 'topic_id' => 3008, 'name' => 'Deforestation', 'description' => 'Causes, effects and reading on deforestation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 433, 'topic_id' => 3008, 'name' => 'Climate Change Impacts', 'description' => 'Reading about consequences of global climate change.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 434, 'topic_id' => 3008, 'name' => 'Environmental Reading Comprehension', 'description' => 'Comprehension exercises on environmental topics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 4.2 Grammar and Vocabulary (topic_id=3009)
            ['id' => 435, 'topic_id' => 3009, 'name' => 'Ecological Collocations', 'description' => 'Common word partnerships in environmental discourse.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 436, 'topic_id' => 3009, 'name' => 'Environmental Science Terminology', 'description' => 'Key terms used in environmental science contexts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 437, 'topic_id' => 3009, 'name' => 'Cause and Effect Connectors', 'description' => 'Linking words and phrases expressing causation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 438, 'topic_id' => 3009, 'name' => 'Cause and Effect Sentence Structures', 'description' => 'Grammatical patterns for expressing cause and effect.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.1 Reading and Case Studies (topic_id=3010)
            ['id' => 439, 'topic_id' => 3010, 'name' => 'Types of Cultural Heritage', 'description' => 'Tangible and intangible cultural heritage categories.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 440, 'topic_id' => 3010, 'name' => 'Historical Conservation', 'description' => 'Methods and importance of preserving historical sites.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 441, 'topic_id' => 3010, 'name' => 'Indigenous Knowledge Systems', 'description' => 'Reading on traditional knowledge and its cultural value.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 442, 'topic_id' => 3010, 'name' => 'Biodiversity Conservation', 'description' => 'Relationship between cultural practices and biodiversity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // 5.2 Speaking and Collaborative Tasks (topic_id=3011)
            ['id' => 443, 'topic_id' => 3011, 'name' => 'Introducing Tourist Sites', 'description' => 'Language for presenting and describing tourist attractions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 444, 'topic_id' => 3011, 'name' => 'Tourism Communication Skills', 'description' => 'Effective communication strategies in tourism contexts.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 445, 'topic_id' => 3011, 'name' => 'Group Discussions', 'description' => 'Collaborative discussion techniques for heritage topics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 446, 'topic_id' => 3011, 'name' => 'Heritage Promotion Strategies', 'description' => 'Language and strategies for promoting cultural heritage.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 447, 'topic_id' => 3011, 'name' => 'Heritage Protection Strategies', 'description' => 'Discussing methods for protecting cultural heritage.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
