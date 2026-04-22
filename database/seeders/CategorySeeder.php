<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Exit Exam Tips',
                'slug' => 'exit-exam-tips',
                'description' => 'Essential tips and strategies for passing your exit exams',
            ],
            [
                'name' => 'Grade 12 Study Materials',
                'slug' => 'grade-12-study-materials',
                'description' => 'Comprehensive study materials for Grade 12 students',
            ],
            [
                'name' => 'Scholarship Opportunities',
                'slug' => 'scholarship-opportunities',
                'description' => 'Latest scholarship opportunities and application guides',
            ],
            [
                'name' => 'University Entrance Preparation',
                'slug' => 'university-entrance-preparation',
                'description' => 'Guides and resources for university entrance exams',
            ],
            [
                'name' => 'Science Subjects',
                'slug' => 'science-subjects',
                'description' => 'Study materials for Biology, Physics, and Chemistry',
            ],
            [
                'name' => 'Mathematics',
                'slug' => 'mathematics',
                'description' => 'Math problems, formulas, and exam preparation',
            ],
            [
                'name' => 'English Language',
                'slug' => 'english-language',
                'description' => 'English language skills and literature resources',
            ],
            [
                'name' => 'Past Exam Questions',
                'slug' => 'past-exam-questions',
                'description' => 'Previous years exam questions and answers',
            ],
            [
                'name' => 'Sport',
                'slug' => 'sport',
                'description' => 'Latest news and updates from the world of sports',
            ],
            [
                'name' => 'News',
                'slug' => 'news',
                'description' => 'Breaking news and current events',
            ],
            [
                'name' => 'Jobs',
                'slug' => 'jobs',
                'description' => 'Latest job openings and career opportunities',
            ],
            [
                'name' => 'Science',
                'slug' => 'science',
                'description' => 'Scientific discoveries, research, and educational content',
            ],
            [
                'name' => 'Academics',
                'slug' => 'academics',
                'description' => 'Academic resources and educational guidance',
            ],
            [
                'name' => 'Healthy',
                'slug' => 'healthy',
                'description' => 'Health tips, wellness, and medical advice',
            ],
            [
                'name' => 'Tech Tips',
                'slug' => 'tech-tips',
                'description' => 'Useful technology tips, tricks, and tutorials',
            ],
            [
                'name' => 'Finance',
                'slug' => 'finance',
                'description' => 'Student financial literacy, budgeting, and loan guides',
            ],
            [
                'name' => 'Exam Tips',
                'slug' => 'exam-tips',
                'description' => 'Proven strategies and tips for various academic examinations',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description']
                ]
            );
        }
        
        $this->command->info('Categories seeded successfully!');
    }
}
