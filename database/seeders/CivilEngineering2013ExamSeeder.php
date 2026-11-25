<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineering2013ExamSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table uses exam_title + category_id (there are no
        // title/exam_category_id columns). ISRO papers are civil-engineering
        // job-exam content, so resolve the Job Exam category by slug rather
        // than hardcoding an id, and set the required created_by FK.
        $categoryId = DB::table('exam_categories')->where('slug', 'job-exam')->value('id')
            ?? DB::table('exam_categories')->orderBy('id')->value('id');
        if (!$categoryId) {
            $this->command->error('No exam categories found! Run a category seeder first.');
            return;
        }

        Exam::updateOrCreate(
            ['exam_title' => 'Civil Engineering 2013 - ISRO'],
            [
                'category_id' => $categoryId,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $this->command->info('Civil Engineering 2013 - ISRO exam seeded.');
    }
}
