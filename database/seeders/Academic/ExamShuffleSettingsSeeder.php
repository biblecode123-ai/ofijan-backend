<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamShuffleSettings;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExamShuffleSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // Get some exams to apply shuffle settings to
        $exams = Exam::take(5)->get();

        foreach ($exams as $index => $exam) {
            ExamShuffleSettings::updateOrCreate(
                ['exam_id' => $exam->id],
                [
                    'shuffle_questions' => true,
                    'shuffle_options' => true,
                    'shuffle_type' => ['all', 'specific', 'none'][$index % 3],
                    'shuffle_specific_questions' => $index % 2 === 0 ? [1, 3, 5] : null,
                    'enabled' => true,
                    'created_by' => $admin->id,
                ]
            );
        }

        $this->command->info('Exam shuffle settings seeded successfully!');
    }
}
