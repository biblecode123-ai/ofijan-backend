<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationSystemExamSeeder extends Seeder
{
    public function run(): void
    {
        // Topic Mapping
        $topicIds = [];
        $topics = array (
);

        foreach ($topics as $name) {
            $topicIds[$name] = DB::table('topics')->updateOrInsert(
                ['topic_name' => $name],
                ['is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
            );
            $topicIds[$name] = DB::table('topics')->where('topic_name', $name)->value('id');
        }

        // Seeding Questions and Options
    }
}
