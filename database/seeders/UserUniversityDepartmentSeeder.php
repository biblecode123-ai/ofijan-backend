<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserUniversityDepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $universityCount = DB::table('universities')->count();
        if ($universityCount === 0) {
            $this->command->warn('No universities found. Skipping user-university assignment.');
            return;
        }

        $departmentCount = DB::table('departments')->count();

        $studentRole = DB::table('roles')->where('slug', 'student')->first();
        if (!$studentRole) {
            $this->command->warn('Student role not found. Skipping.');
            return;
        }

        $studentIds = DB::table('users')
            ->where('role_id', $studentRole->id)
            ->whereNull('university_id')
            ->pluck('id');

        if ($studentIds->isEmpty()) {
            $this->command->info('All students already have university assignments.');
            return;
        }

        $universityIds = DB::table('universities')->pluck('id')->toArray();
        $departmentIds = $departmentCount > 0 ? DB::table('departments')->pluck('id')->toArray() : [];

        $updates = [];
        foreach ($studentIds as $studentId) {
            $updates[] = [
                'university_id' => $universityIds[array_rand($universityIds)],
                'department_id' => !empty($departmentIds) ? $departmentIds[array_rand($departmentIds)] : null,
            ];
        }

        foreach ($updates as $i => $update) {
            DB::table('users')
                ->where('id', $studentIds[$i])
                ->update($update);
        }

        $this->command->info("Assigned university and department to " . count($updates) . " students.");

        $backfilled = DB::table('student_exam_preferences')
            ->join('users', 'users.id', '=', 'student_exam_preferences.student_id')
            ->whereNull('student_exam_preferences.department_id')
            ->whereNotNull('users.department_id')
            ->update(['student_exam_preferences.department_id' => DB::raw('users.department_id')]);

        $this->command->info("Backfilled department_id on {$backfilled} student_exam_preferences records.");

        if (!empty($departmentIds)) {
            $deptOnlyStudents = DB::table('users')
                ->where('role_id', $studentRole->id)
                ->whereNotNull('university_id')
                ->whereNull('department_id')
                ->pluck('id');

            foreach ($deptOnlyStudents as $studentId) {
                DB::table('users')
                    ->where('id', $studentId)
                    ->update(['department_id' => $departmentIds[array_rand($departmentIds)]]);
            }

            if ($deptOnlyStudents->isNotEmpty()) {
                $this->command->info("Assigned department_id to " . $deptOnlyStudents->count() . " students who had university but no department.");
            }
        }
    }
}
