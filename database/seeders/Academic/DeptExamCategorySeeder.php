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
        $this->assignByCollege(6, 'coc', 'COC Exam Category', $matchedIds);

        // Freshman departments -> Freshman Exam
        $this->assignByName(['Freshman - Natural', 'Freshman - Social'], 'freshman-exam', 'Freshman Exam', $matchedIds);

        // Grade 12 departments -> Grade 12 categories
        $this->assignByName(['Grade 12 Social'], 'grade-12-social', 'Grade 12-social', $matchedIds);
        $this->assignByName(['Grade 12 Natural'], 'grade-12-natural', 'Grade 12-natural', $matchedIds);

        // Grade 8 -> Grade 8 exam category
        $this->assignByName(['Grade 8'], 'grade-8', 'Grade 8', $matchedIds);

        // Grade 6 -> Grade 6 exam category
        $this->assignByName(['Grade 6'], 'grade-6', 'Grade 6', $matchedIds);

        // Job Exam department -> Job Exam category - create if missing
        $this->assignJobDepartment($matchedIds);

        // GAT -> GAT exam category
        $this->assignByName(['GAT', '_GAT Graduate Admission Test', 'General Aptitude Test'], 'gat', 'GAT', $matchedIds);

        // Everything else -> Exit Exam
        $this->assignRestToExitExam($matchedIds);

        $this->command->info("Department <-> Exam Category mappings completed.");
    }

    /**
     * Resolve an exam category id by pinned id and/or slug, creating the row
     * when neither resolves. Category ids differ between environments (databases
     * seeded from production dumps have different ids than the seeder pins), so
     * every lookup goes: pinned id (if its slug matches) -> slug -> create.
     */
    private function resolveCategoryId(int $pinnedId, string $slug): int
    {
        $byId = DB::table('exam_categories')->where('id', $pinnedId)->first();
        if ($byId && $byId->slug === $slug) {
            return (int) $byId->id;
        }

        $bySlug = DB::table('exam_categories')->where('slug', $slug)->whereNull('deleted_at')->value('id');
        if ($bySlug) {
            return (int) $bySlug;
        }

        $id = DB::table('exam_categories')->insertGetId([
            'name' => ucfirst(str_replace('-', ' ', $slug)),
            'slug' => $slug,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ]);
        $this->command->info("Created missing exam category '{$slug}' (id=$id).");

        return (int) $id;
    }

    /**
     * Assign every department of a college to an exam category.
     */
    private function assignByCollege(int $collegeId, string $categorySlug, string $label, array &$matchedIds): void
    {
        $categoryId = $this->resolveCategoryId(0, $categorySlug);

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
    private function assignByName(array $names, string $categorySlug, string $label, array &$matchedIds): void
    {
        $ids = DB::table('departments')
            ->whereNull('deleted_at')
            ->whereIn('name', $names)
            ->get();

        if ($ids->isEmpty()) {
            $this->command->line("No departments named " . implode(' / ', $names) . " — skipped ($label).");
            return;
        }

        $categoryId = $this->resolveCategoryId(0, $categorySlug);

        DB::table('departments')
            ->whereIn('id', $ids->pluck('id'))
            ->update(['exam_category_id' => $categoryId]);

        $matchedIds = array_merge($matchedIds, $ids->pluck('id')->all());

        $this->command->info("Linked " . count($ids) . " department(s) named " . implode(' / ', $names) . " to exam_category_id=$categoryId ($label).");
    }

    /**
     * Ensure the Job Exam department exists and link it to the Job Exam category.
     */
    private function assignJobDepartment(array &$matchedIds): void
    {
        $rows = DB::table('departments')
            ->whereNull('deleted_at')
            ->whereIn('name', ['Job Exam', 'Job'])
            ->orderBy('id')
            ->get();

        if ($rows->isNotEmpty()) {
            $categoryId = $this->resolveCategoryId(6, 'job-exam');

            foreach ($rows as $row) {
                DB::table('departments')->where('id', $row->id)->update(['exam_category_id' => $categoryId]);
                if ($row->name !== 'Job Exam') {
                    DB::table('departments')->where('id', $row->id)->update(['name' => 'Job Exam']);
                }
                $matchedIds[] = $row->id;
                $this->command->info("Linked department 'Job Exam' (id={$row->id}) to exam_category_id=$categoryId (Job Exam).");
            }

            return;
        }

        // Resolve the owning college (full catalog seeds id 13 = "Job").
        // On sparse databases the college may not exist yet — create it so
        // the FK holds instead of crashing the whole seeder run.
        $collegeId = DB::table('colleges')->where('id', 13)->value('id')
            ?? DB::table('colleges')->where('topic_name', 'Job')->value('id');
        if (! $collegeId) {
            $collegeId = DB::table('colleges')->insertGetId([
                'name' => 'Job',
                'abbreviation' => 'job',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]);
            $this->command->info("Created missing 'Job' college (id=$collegeId).");
        }

        $categoryId = $this->resolveCategoryId(6, 'job-exam');
        $newId = DB::table('departments')->insertGetId([
            'name' => 'Job Exam',
            'abbreviation' => 'JE',
            'college_id' => $collegeId,
            'exam_category_id' => $categoryId,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ]);
        $matchedIds[] = $newId;
        $this->command->info("Created department 'Job Exam' (id=$newId) linked to exam_category_id=$categoryId (Job Exam).");
    }

    /**
     * Everything that was not explicitly mapped falls back to Exit Exam.
     */
    private function assignRestToExitExam(array $matchedIds): void
    {
        $categoryId = $this->resolveCategoryId(5, 'exit-exam');

        $updated = DB::table('departments')
            ->whereNull('deleted_at')
            ->whereNotIn('id', $matchedIds)
            ->update(['exam_category_id' => $categoryId]);

        $this->command->info("Assigned remaining {$updated} department(s) to exam_category_id=$categoryId (Exit Exam).");
    }
}

