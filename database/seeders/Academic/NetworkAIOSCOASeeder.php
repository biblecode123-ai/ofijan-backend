<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NetworkAIOSCOASeeder extends Seeder
{
    public function run(): void
    {
        ->command->info('Seeding Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination...');

        // Ensure exam category exists
         = DB::table('exam_categories')->where('slug', 'network-ai-os-coa')->first();
        if ( && ->id > 0) {
             = (int) ->id;
        } else {
            if ( && ->id <= 0) {
                DB::table('exam_categories')->where('id', ->id)->delete();
            }
             = DB::table('exam_categories')->insertGetId([
                'name' => 'Network / AI / OS / COA',
                'slug' => 'network-ai-os-coa',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Insert or update exam record
        DB::table('exams')->updateOrInsert(
            ['exam_title' => 'Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination'],
            [
                'description' => 'Model examination covering network, AI, OS and computer organization topics.',
                'category_id' => ,
                'created_by' => DB::table('users')->value('id') ?? 1,
                'total_time' => 1440,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
         = DB::table('exams')->where('exam_title', 'Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination')->value('id');

        // Load questions JSON (same location as other seeders)
         = file_get_contents(base_path('parsed_questions.json'));
        if (!mb_check_encoding(, 'UTF-8')) {
            ->command->error('parsed_questions.json is not UTF-8 encoded.');
            return;
        }
         = json_decode(, true);

        if (!is_array()) {
            ->command->error('Failed to decode questions JSON.');
            return;
        }

         = DB::table('users')->value('id') ?? 1;

        foreach ( as ) {
            if (!is_array()) continue;

             = DB::table('questions')->insertGetId([
                'question_text' => ['text'] ?? 'No text',
                'question_type' => 'multiple_choice',
                'answer' => ['answer'] ?? null,
                'explanation' => ['explanation'] ?? null,
                'bloom_level' => ['bloom_level'] ?? null,
                'created_by' => ,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => ,
                'question_id' => ,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!empty(['options']) && is_array(['options'])) {
                foreach (['options'] as  => ) {
                     = ['text'] ?? '';
                     = ['is_correct'] ?? 0;
                    DB::table('question_options')->insert([
                        'question_id' => ,
                        'option_text' => ,
                        'option_label' => chr(65 + ),
                        'is_correct' => ,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        ->command->info('Seeded ' . count() . ' questions for Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination.');
    }
}
?>
