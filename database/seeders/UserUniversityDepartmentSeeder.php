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
    }
}
