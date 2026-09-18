<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BaseTopicsSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['id' => 1, 'topic_name' => 'General Knowledge', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'topic_name' => 'Specific Subjects', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'topic_name' => 'Mathematics',       'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'topic_name' => 'English',           'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'topic_name' => 'Science',           'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('topics')->insertOrIgnore($topics);
        $this->command->info('Seeded ' . count($topics) . ' base topics.');
    }
}
