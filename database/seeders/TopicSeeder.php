<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Support\Facades\DB;

class TopicSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $this->parseSqlStream('topics.sql', [
            'topics' => function ($data) {
                if (empty($data['title'])) return;

                Topic::updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'topic_name' => $data['title'],
                        'is_active' => ($data['deleted_at'] === null),
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                    ]
                );
            }
        ]);

        // Create fallback topics if they don't exist
        Topic::updateOrCreate(['id' => 1], ['topic_name' => 'General Knowledge', 'is_active' => true]);
        Topic::updateOrCreate(['id' => 2], ['topic_name' => 'Specific Subjects', 'is_active' => true]);

        $this->command->info('Topics migrated successfully!');
    }
}
