<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExamMode;

class ExamModeSeeder extends Seeder
{
    /**
     * Seed the exam_modes table with the standard mode definitions.
     * These modes replace the old hardcoded enum on exam_attempts.mode.
     *
     * @return void
     */
    public function run(): void
    {
        $modes = [
            [
                'name'        => 'study',
                'label'       => 'Study Mode',
                'description' => 'Relaxed mode for learning — answers are shown after each question.',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'test',
                'label'       => 'Test Mode',
                'description' => 'Classic timed exam — results are revealed at the end.',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'gaming',
                'label'       => 'Gaming Mode',
                'description' => 'Competitive, streak-based mode for premium users.',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'real_state',
                'label'       => 'Real Exam Mode',
                'description' => 'Password-protected, strictly timed mode that simulates an official exam.',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        foreach ($modes as $mode) {
            ExamMode::updateOrCreate(['name' => $mode['name']], $mode);
        }

        $this->command->info('Exam modes seeded: study, test, gaming, real_state');
    }
}
