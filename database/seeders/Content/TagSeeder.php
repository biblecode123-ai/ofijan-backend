<?php

namespace Database\Seeders\Content;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Mathematics', 'slug' => 'mathematics'],
            ['name' => 'Biology', 'slug' => 'biology'],
            ['name' => 'Physics', 'slug' => 'physics'],
            ['name' => 'Chemistry', 'slug' => 'chemistry'],
            ['name' => 'Exam Strategy', 'slug' => 'exam-strategy'],
            ['name' => 'Study Tips', 'slug' => 'study-tips'],
            ['name' => 'Scholarship', 'slug' => 'scholarship'],
            ['name' => 'University', 'slug' => 'university'],
            ['name' => 'Grade 12', 'slug' => 'grade-12'],
            ['name' => 'Past Papers', 'slug' => 'past-papers'],
            ['name' => 'Practice Questions', 'slug' => 'practice-questions'],
            ['name' => 'Time Management', 'slug' => 'time-management'],
            ['name' => 'English', 'slug' => 'english'],
            ['name' => 'Essay Writing', 'slug' => 'essay-writing'],
            ['name' => 'Revision', 'slug' => 'revision'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(
                ['slug' => $tag['slug']],
                ['name' => $tag['name']]
            );
        }
        
        $this->command->info('Tags seeded successfully!');
    }
}
