<?php

namespace Database\Seeders\Academic;

use App\Models\ExamCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Quiz Exam Category Seeder
 * 
 * Seeds single "Quiz" category with quiz-specific rules
 */
class QuizExamCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding Quiz Exam Categories...');
        
        // Create single Quiz category
        $category = [
            'name' => 'Quiz',
            'slug' => 'quiz',
            'description' => 'Quiz competitions with 24-minute time limit',
            'is_active' => true,
        ];

        ExamCategory::updateOrCreate(['slug' => 'quiz'], $category);
        
        $this->command->info("  ✓ Created: {$category['name']}");
        $this->command->info("✅ Quiz category seeded successfully!");
    }
}
