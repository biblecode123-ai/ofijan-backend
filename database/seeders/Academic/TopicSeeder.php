<?php

namespace Database\Seeders\Academic;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Topic;

class TopicSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('topics')) {
            $this->command->warn('Table topics does not exist. Skipping seeder.');
            return;
        }

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'topics' => function ($data) {
                if (empty($data['title'])) {
                    return;
                }

                Topic::updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'topic_name' => trim(strip_tags(html_entity_decode($data['title']))),
                        'is_active' => ($data['deleted_at'] === null),
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                    ]
                );
            },
        ]);

        // Create fallback topics if they don't exist
        $fallbacks = [
            ['id' => 1, 'name' => 'General Knowledge'],
            ['id' => 2, 'name' => 'Specific Subjects'],
            ['id' => 3, 'name' => 'Mathematics'],
            ['id' => 4, 'name' => 'English'],
            ['id' => 5, 'name' => 'Science'],
        ];

        foreach ($fallbacks as $f) {
            Topic::updateOrCreate(['id' => $f['id']], ['topic_name' => $f['name'], 'is_active' => true]);
        }

        $this->command->info('Topics migrated successfully!');
    }
}
