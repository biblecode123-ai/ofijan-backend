<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserUniversityDepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $this->assignUniversitiesAndDepartments();
        $this->generatePhoneNumbers();
    }

    /**
     * Assign university_id and department_id to students missing them.
     */
    private function assignUniversitiesAndDepartments(): void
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

        $universityIds = DB::table('universities')->pluck('id')->toArray();
        $departmentIds = $departmentCount > 0 ? DB::table('departments')->pluck('id')->toArray() : [];

        // Assign university_id to students missing it
        $noUniStudents = DB::table('users')
            ->where('role_id', $studentRole->id)
            ->whereNull('university_id')
            ->pluck('id');

        if ($noUniStudents->isNotEmpty()) {
            foreach ($noUniStudents as $studentId) {
                DB::table('users')
                    ->where('id', $studentId)
                    ->update([
                        'university_id' => $universityIds[array_rand($universityIds)],
                    ]);
            }
            $this->command->info("Assigned university_id to " . $noUniStudents->count() . " students.");
        } else {
            $this->command->info('All students already have university assignments.');
        }

        // Assign department_id to students missing it (if departments exist)
        if (!empty($departmentIds)) {
            $noDeptStudents = DB::table('users')
                ->where('role_id', $studentRole->id)
                ->whereNull('department_id')
                ->pluck('id');

            if ($noDeptStudents->isNotEmpty()) {
                foreach ($noDeptStudents as $studentId) {
                    DB::table('users')
                        ->where('id', $studentId)
                        ->update([
                            'department_id' => $departmentIds[array_rand($departmentIds)],
                        ]);
                }
                $this->command->info("Assigned department_id to " . $noDeptStudents->count() . " students.");
            }
        }

        // Backfill department_id on student_exam_preferences from users table
        $backfilled = DB::table('student_exam_preferences')
            ->join('users', 'users.id', '=', 'student_exam_preferences.student_id')
            ->whereNull('student_exam_preferences.department_id')
            ->whereNotNull('users.department_id')
            ->update(['student_exam_preferences.department_id' => DB::raw('users.department_id')]);

        if ($backfilled > 0) {
            $this->command->info("Backfilled department_id on {$backfilled} student_exam_preferences records.");
        }
    }

    /**
     * Generate Ethiopian phone numbers for users who don't have one.
     * Ethiopian format: +2519XXXXXXXX (9 digits after +2519)
     */
    private function generatePhoneNumbers(): void
    {
        $noPhoneUsers = DB::table('users')
            ->whereNull('phone_number')
            ->orWhere('phone_number', '')
            ->pluck('id');

        if ($noPhoneUsers->isEmpty()) {
            $this->command->info('All users already have phone numbers.');
            return;
        }

        $existingPhones = DB::table('users')
            ->whereNotNull('phone_number')
            ->where('phone_number', '!=', '')
            ->pluck('phone_number')
            ->toArray();

        $existingSet = array_flip($existingPhones);
        $generatedCount = 0;

        foreach ($noPhoneUsers as $userId) {
            $phone = $this->generateUniqueEthiopianPhone($existingSet);
            if ($phone) {
                DB::table('users')
                    ->where('id', $userId)
                    ->update(['phone_number' => $phone]);
                $generatedCount++;
            }
        }

        $this->command->info("Generated phone numbers for {$generatedCount} users.");
    }

    /**
     * Generate a unique Ethiopian phone number.
     * Format: +251-9X-XXX-XXXX (10 digits after +251)
     */
    private function generateUniqueEthiopianPhone(array &$existingSet): string
    {
        $attempts = 0;
        $maxAttempts = 100;

        while ($attempts < $maxAttempts) {
            // Ethiopian mobile: +251 9X XXX XXXX
            // Operators: 91 (Ethio), 92 (Safaricom), 93 (Ethio), 94 (Ethio), 95 (Safaricom), 96 (Ethio), 97 (Safaricom), 98 (Ethio)
            $prefix = '2519' . random_int(1, 8);
            $suffix = str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
            $phone = '+' . $prefix . $suffix;

            if (!isset($existingSet[$phone])) {
                $existingSet[$phone] = true;
                return $phone;
            }
            $attempts++;
        }

        // Fallback: use a timestamp-based unique number
        return '+2519' . random_int(1, 8) . substr(str_replace([' ', '.', ':'], '', microtime()), -8);
    }
}
