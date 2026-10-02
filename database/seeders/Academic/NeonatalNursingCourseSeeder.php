<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NeonatalNursingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Neonatal Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Sciences Degree in Neonatal Nursing',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created department ' . $deptName . ' (id ' . $deptId . ').');
        } else {
            $deptId = $dept->id;
        }

        $courses = [
            ['id' => 7760, 'code' => 'NN-3101', 'name' => 'Foundation of Neonatal Nursing', 'credit_hours' => 6],
            ['id' => 7761, 'code' => 'NN-3201', 'name' => 'Neonatal Nursing I', 'credit_hours' => 8],
            ['id' => 7762, 'code' => 'NN-3202', 'name' => 'Neonatal Nursing II', 'credit_hours' => 11],
            ['id' => 7763, 'code' => 'NN-3203', 'name' => 'Neonatal Nursing III', 'credit_hours' => 8],
            ['id' => 7764, 'code' => 'NN-3301', 'name' => 'Newborn Care (Maternity Nursing)', 'credit_hours' => 7],
            ['id' => 7765, 'code' => 'NN-3102', 'name' => 'Foundation of Neonatal Nursing (Professional Ethics)', 'credit_hours' => 2],
            ['id' => 7766, 'code' => 'NN-4101', 'name' => 'Health Education', 'credit_hours' => 1],
            ['id' => 7767, 'code' => 'NN-4102', 'name' => 'Nutrition in Health and Illness', 'credit_hours' => 2],
            ['id' => 7768, 'code' => 'NN-4201', 'name' => 'Nursing Leadership and Administration', 'credit_hours' => 1],
            ['id' => 7769, 'code' => 'NN-4202', 'name' => 'Health Service Management', 'credit_hours' => 1],
            ['id' => 7770, 'code' => 'NN-4203', 'name' => 'Health Economics', 'credit_hours' => 1],
            ['id' => 7771, 'code' => 'NN-5101', 'name' => 'Research Methodology', 'credit_hours' => 2],
            ['id' => 7772, 'code' => 'NN-5102', 'name' => 'Measurement of Health and Disease (Biostatistics and Epidemiology)', 'credit_hours' => 2],
        ];

        foreach ($courses as $course) {
            $course['is_active'] = 1;
            $course['created_at'] = now();
            $course['updated_at'] = now();

            DB::table('courses')->insertOrIgnore([$course]);

            DB::table('course_department')->insertOrIgnore([
                'course_id' => $course['id'],
                'department_id' => $deptId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Seeded ' . count($courses) . ' Neonatal Nursing exit-exam courses (department ' . $deptId . ').');
    }
}
