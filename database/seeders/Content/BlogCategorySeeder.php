<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $data = [
            ['id' => '1', 'name' => 'Exit Exam Tips', 'slug' => 'exit-exam-tips', 'description' => 'Essential tips and strategies for passing your exit exams', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:40', 'updated_at' => '2026-04-25 03:49:40', 'deleted_at' => null],
            ['id' => '2', 'name' => 'Grade 12 Study Materials', 'slug' => 'grade-12-study-materials', 'description' => 'Comprehensive study materials for Grade 12 students', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '3', 'name' => 'Scholarship Opportunities', 'slug' => 'scholarship-opportunities', 'description' => 'Latest scholarship opportunities and application guides', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '4', 'name' => 'University Entrance Preparation', 'slug' => 'university-entrance-preparation', 'description' => 'Guides and resources for university entrance exams', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '5', 'name' => 'Science Subjects', 'slug' => 'science-subjects', 'description' => 'Study materials for Biology, Physics, and Chemistry', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '6', 'name' => 'Mathematics', 'slug' => 'mathematics', 'description' => 'Math problems, formulas, and exam preparation', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '7', 'name' => 'English Language', 'slug' => 'english-language', 'description' => 'English language skills and literature resources', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '8', 'name' => 'Past Exam Questions', 'slug' => 'past-exam-questions', 'description' => 'Previous years exam questions and answers', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '9', 'name' => 'Sport', 'slug' => 'sport', 'description' => 'Latest news and updates from the world of sports', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '10', 'name' => 'News', 'slug' => 'news', 'description' => 'Breaking news and current events', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '11', 'name' => 'Jobs', 'slug' => 'jobs', 'description' => 'Latest job openings and career opportunities', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '12', 'name' => 'Science', 'slug' => 'science', 'description' => 'Scientific discoveries, research, and educational content', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '13', 'name' => 'Academics', 'slug' => 'academics', 'description' => 'Academic resources and educational guidance', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '14', 'name' => 'Healthy', 'slug' => 'healthy', 'description' => 'Health tips, wellness, and medical advice', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '15', 'name' => 'Tech Tips', 'slug' => 'tech-tips', 'description' => 'Useful technology tips, tricks, and tutorials', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '16', 'name' => 'Finance', 'slug' => 'finance', 'description' => 'Student financial literacy, budgeting, and loan guides', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '17', 'name' => 'Exam Tips', 'slug' => 'exam-tips', 'description' => 'Proven strategies and tips for various academic examinations', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('blog_categories')->insert($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'blog_categories'.");
    }
=======
        DB::table('blog_categories')->delete();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Exit Exam Tips', 'slug' => 'exit-exam-tips', 'description' => 'Essential tips and strategies for passing your exit exams', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:40', 'updated_at' => '2026-04-25 03:49:40', 'deleted_at' => null],
            ['id' => 2, 'name' => 'Grade 12 Study Materials', 'slug' => 'grade-12-study-materials', 'description' => 'Comprehensive study materials for Grade 12 students', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 3, 'name' => 'Scholarship Opportunities', 'slug' => 'scholarship-opportunities', 'description' => 'Latest scholarship opportunities and application guides', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 4, 'name' => 'University Entrance Preparation', 'slug' => 'university-entrance-preparation', 'description' => 'Guides and resources for university entrance exams', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 5, 'name' => 'Science Subjects', 'slug' => 'science-subjects', 'description' => 'Study materials for Biology, Physics, and Chemistry', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 6, 'name' => 'Mathematics', 'slug' => 'mathematics', 'description' => 'Math problems, formulas, and exam preparation', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 7, 'name' => 'English Language', 'slug' => 'english-language', 'description' => 'English language skills and literature resources', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 8, 'name' => 'Past Exam Questions', 'slug' => 'past-exam-questions', 'description' => 'Previous years exam questions and answers', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 9, 'name' => 'Sport', 'slug' => 'sport', 'description' => 'Latest news and updates from the world of sports', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 10, 'name' => 'News', 'slug' => 'news', 'description' => 'Breaking news and current events', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 11, 'name' => 'Jobs', 'slug' => 'jobs', 'description' => 'Latest job openings and career opportunities', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 12, 'name' => 'Science', 'slug' => 'science', 'description' => 'Scientific discoveries, research, and educational content', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 13, 'name' => 'Academics', 'slug' => 'academics', 'description' => 'Academic resources and educational guidance', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 14, 'name' => 'Healthy', 'slug' => 'healthy', 'description' => 'Health tips, wellness, and medical advice', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 15, 'name' => 'Tech Tips', 'slug' => 'tech-tips', 'description' => 'Useful technology tips, tricks, and tutorials', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 16, 'name' => 'Finance', 'slug' => 'finance', 'description' => 'Student financial literacy, budgeting, and loan guides', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 17, 'name' => 'Exam Tips', 'slug' => 'exam-tips', 'description' => 'Proven strategies and tips for various academic examinations', 'telegram_channel_id' => null, 'telegram_channel_username' => null, 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
        ];

        DB::table('blog_categories')->insertOrIgnore($data);
    }

>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
}
