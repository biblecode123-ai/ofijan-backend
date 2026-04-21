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

        $this->command->info('Topics migrated successfully!');
    }
}
