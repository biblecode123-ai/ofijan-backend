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
                    'description' => 'National Graduate Admission Test (GAT/NGAT) for Ethiopian universities',
                ]
            );

            $department = Department::firstOrCreate(
                ['name' => 'GAT/NGAT'],
                [
                    'abbreviation' => 'GAT/NGAT',
                    'exam_category_id' => $category->id,
                    'description' => 'Comprehensive preparation curriculum for the Ethiopian Graduate Admission Test and National Graduate Admission Test.',
                ]
            );

            if (!User::where('id', 1)->exists() && User::count() === 0) {
                User::create([
                    'id' => 1,
                    'name' => 'GAT/NGAT Curriculum Admin',
                    'email' => 'gat_admin@ofijan.com',
                    'password' => bcrypt('password'),
                    'is_active' => true,
                ]);
            }

            $this->call([
                GATNGATCurriculumSeeder::class,
            ]);
        });
    }
}
