<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\ExamCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GATShortNotesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $category = ExamCategory::firstOrCreate(
                ['slug' => 'ngat'],
                [
                    'name' => 'National Graduate Admission Test (NGAT)',
                    'category_name' => 'National Graduate Admission Test (NGAT)',
                    'description' => 'National Graduate Admission Test (GAT/NGAT) for Ethiopian universities',
                ]
            );

            $department = Department::firstOrCreate(
                ['code' => 'GAT'],
                [
                    'name' => 'Graduate Admission Test (GAT)',
                    'abbreviation' => 'GAT',
                    'exam_category_id' => $category->id,
                    'description' => 'National Graduate Admission Test preparation department covering Verbal, Quantitative, and Analytical reasoning.',
                ]
            );

            if (!User::where('id', 1)->exists() && User::count() === 0) {
                User::create([
                    'id' => 1,
                    'name' => 'GAT Curriculum Admin',
                    'email' => 'gat_admin@ofijan.com',
                    'password' => bcrypt('password'),
                    'is_active' => true,
                ]);
            }

            $this->call([
                GATVerbalReasoningSeeder::class,
                GATQuantitativeReasoningSeeder::class,
                GATAnalyticalReasoningSeeder::class,
            ]);
        });
    }
}
