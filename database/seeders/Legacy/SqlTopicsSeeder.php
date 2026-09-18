<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Topic;

class SqlTopicsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'topics' => function (array $data) {
                Topic::updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'topic_name' => $data['title'] ?? 'Unnamed Topic',
                        'is_active' => true,
                        'created_at' => empty($data['created_at']) ? now() : $data['created_at'],
                        'updated_at' => empty($data['updated_at']) ? now() : $data['updated_at'],
                        'deleted_at' => empty($data['deleted_at']) ? null : $data['deleted_at'],
                    ]
                );
            }
        ]);

        $this->command->info("Topics migrated successfully!");
    }
}
