<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeptExamCategorySeeder extends Seeder
{
    public function run(): void
    {
        $matchedIds = [];

        // COC (competency) exam departments seeded by Refactored\CoCDepartmentsSeeder
        // live under college_id 6. Note: this is the COC exam category, NOT the
        // "College of Computing".
        $this->assignByCollege(6, 4, 'COC Exam Category', $matchedIds);

        // Freshman departments -> Freshman Exam (11)
        $this->assignByName(['Freshman - Natural', 'Freshman - Social'], 11, 'Freshman Exam', $matchedIds);

        // Grade 12 departments -> Grade 12 categories
        $this->assignByName(['Grade 12 Social'], 10, 'Grade 12-social', $matchedIds);
        $this->assignByName(['Grade 12 Natural'], 3, 'Grade 12-natural', $matchedIds);

        // Grade 8 -> Grade 8 exam category (2)
        $this->assignByName(['Grade 8'], 2, 'Grade 8', $matchedIds);

        // Grade 6 -> Grade 6 exam category (1)
        $this->assignByName(['Grade 6'], 1, 'Grade 6', $matchedIds);

        // Job Exam department -> Job Exam category (6) - create if missing
        $this->assignJobDepartment($matchedIds);

        // GAT -> GAT exam category (7)
        $this->assignByName(['GAT', '_GAT Graduate Admission Test', 'General Aptitude Test'], 7, 'GAT', $matchedIds);

        // Everything else -> Exit Exam (5)
        $this->assignRestToExitExam($matchedIds);

        $this->command->info("Department <-> Exam Category mappings completed.");
    }

    /**
     * Assign every department of a college to an exam category.
     */
    private function assignByCollege(int $collegeId, int $categoryId, string $label, array &$matchedIds): void
    {
        $ids = DB::table('departments')
            ->where('college_id', $collegeId)
            ->whereNull('deleted_at')
            ->pluck('id');

        DB::table('departments')
            ->whereIn('id', $ids)
            ->update(['exam_category_id' => $categoryId]);

        $matchedIds = array_merge($matchedIds, $ids->all());

        $this->command->info("Linked " . count($ids) . " department(s) (college_id=$collegeId) to exam_category_id=$categoryId ($label).");
    }

    /**
     * Assign departments whose name matches to an exam category.
     */
    private function assignByName(array $names, int $categoryId, string $label, array &$matchedIds): void
    {
        $ids = DB::table('departments')
            ->whereNull('deleted_at')
            ->whereIn('name', $names)
            ->pluck('id');

        DB::table('departments')
            ->whereIn('id', $ids)
            ->update(['exam_category_id' => $categoryId]);

        $matchedIds = array_merge($matchedIds, $ids->all());

        $this->command->info("Linked " . count($ids) . " department(s) named " . implode(' / ', $names) . " to exam_category_id=$categoryId ($label).");
    }

    /**
     * Ensure the Job Exam department exists and link it to the Job Exam category (6).
     */
    private function assignJobDepartment(array &$matchedIds): void
    {
        $rows = DB::table('departments')
            ->whereNull('deleted_at')
            ->whereIn('name', ['Job Exam', 'Job'])
            ->orderBy('id')
            ->get();

        foreach ($rows as $row) {
            DB::table('departments')->where('id', $row->id)->update(['exam_category_id' => 6]);
            if ($row->name !== 'Job Exam') {
                DB::table('departments')->where('id', $row->id)->update(['name' => 'Job Exam']);
            }
            $matchedIds[] = $row->id;
            $this->command->info("Linked department 'Job Exam' (id={$row->id}) to exam_category_id=6 (Job Exam).");
        }

        if ($rows->isEmpty()) {
            $newId = DB::table('departments')->insertGetId([
                'name' => 'Job Exam',
                'abbreviation' => 'JE',
                'college_id' => 13,
                'exam_category_id' => 6,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]);
            $matchedIds[] = $newId;
            $this->command->info("Created department 'Job Exam' (id=$newId) linked to exam_category_id=6 (Job Exam).");
        }
    }

    /**
     * Everything that was not explicitly mapped falls back to Exit Exam (5).
     */
    private function assignRestToExitExam(array $matchedIds): void
    {
        $updated = DB::table('departments')
            ->whereNull('deleted_at')
            ->whereNotIn('id', $matchedIds)
            ->update(['exam_category_id' => 5]);

        $this->command->info("Linked $updated remaining department(s) to exam_category_id=5 (Exit Exam).");
    }
}
