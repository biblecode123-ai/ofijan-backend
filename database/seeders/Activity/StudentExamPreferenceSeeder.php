<?php

namespace Database\Seeders\Activity;

use App\Models\ExamCategory;
use App\Models\StudentExamPreference;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentExamPreferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get students
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();

        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');

            return;
        }

        // Get categories and topics
        $categories = ExamCategory::all();

        if ($categories->isEmpty()) {
            $this->command->warn('No exam categories found. Please run ExamCategorySeeder first.');

            return;
        }

        $preferences = [];

        foreach ($students as $student) {
            $randomCategories = $categories->random(min(2, $categories->count()));
            foreach ($randomCategories as $category) {
                $preferences[] = [
                    'student_id' => $student->id,
                    'category_id' => $category->id,
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30)),
                ];
            }
        }

        // Insert preferences in batches
        foreach (array_chunk($preferences, 100) as $chunk) {
            StudentExamPreference::insert($chunk);
        }
    }
}
