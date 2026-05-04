<?php

namespace Database\Seeders\Content;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $data = [
            ['id' => '1', 'name' => 'Mathematics', 'slug' => 'mathematics', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '2', 'name' => 'Biology', 'slug' => 'biology', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '3', 'name' => 'Physics', 'slug' => 'physics', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '4', 'name' => 'Chemistry', 'slug' => 'chemistry', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => '5', 'name' => 'Exam Strategy', 'slug' => 'exam-strategy', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '6', 'name' => 'Study Tips', 'slug' => 'study-tips', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '7', 'name' => 'Scholarship', 'slug' => 'scholarship', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '8', 'name' => 'University', 'slug' => 'university', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '9', 'name' => 'Grade 12', 'slug' => 'grade-12', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '10', 'name' => 'Past Papers', 'slug' => 'past-papers', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '11', 'name' => 'Practice Questions', 'slug' => 'practice-questions', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '12', 'name' => 'Time Management', 'slug' => 'time-management', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '13', 'name' => 'English', 'slug' => 'english', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '14', 'name' => 'Essay Writing', 'slug' => 'essay-writing', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => '15', 'name' => 'Revision', 'slug' => 'revision', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('tags')->insert($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'tags'.");
    }
=======
        DB::table('tags')->delete();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Mathematics', 'slug' => 'mathematics', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 2, 'name' => 'Biology', 'slug' => 'biology', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 3, 'name' => 'Physics', 'slug' => 'physics', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 4, 'name' => 'Chemistry', 'slug' => 'chemistry', 'created_at' => '2026-04-25 03:49:41', 'updated_at' => '2026-04-25 03:49:41', 'deleted_at' => null],
            ['id' => 5, 'name' => 'Exam Strategy', 'slug' => 'exam-strategy', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 6, 'name' => 'Study Tips', 'slug' => 'study-tips', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 7, 'name' => 'Scholarship', 'slug' => 'scholarship', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 8, 'name' => 'University', 'slug' => 'university', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 9, 'name' => 'Grade 12', 'slug' => 'grade-12', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 10, 'name' => 'Past Papers', 'slug' => 'past-papers', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 11, 'name' => 'Practice Questions', 'slug' => 'practice-questions', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 12, 'name' => 'Time Management', 'slug' => 'time-management', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 13, 'name' => 'English', 'slug' => 'english', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 14, 'name' => 'Essay Writing', 'slug' => 'essay-writing', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
            ['id' => 15, 'name' => 'Revision', 'slug' => 'revision', 'created_at' => '2026-04-25 03:49:42', 'updated_at' => '2026-04-25 03:49:42', 'deleted_at' => null],
        ];

        DB::table('tags')->insertOrIgnore($data);
    }

>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
}
