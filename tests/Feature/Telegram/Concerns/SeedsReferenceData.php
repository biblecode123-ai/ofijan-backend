<?php

namespace Tests\Feature\Telegram\Concerns;

use App\Models\ExamCategory;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\DB;

/**
 * Guarantees the reference rows the Telegram fixtures depend on.
 *
 * Seeding runs only when the target database lacks the rows, so a
 * pre-populated database is never modified.
 */
trait SeedsReferenceData
{
    /** Canonical taxonomy: slug => display name. Kept as a method for PHP 8.1 compatibility. */
    private function examCategories(): array
    {
        return [
            'grade-6'          => 'Grade 6',
            'grade-8'          => 'Grade 8',
            'grade-12-natural' => 'Grade 12-natural',
            'grade-12-social'  => 'Grade 12-social',
            'exit-exam'        => 'Exit Exam',
            'job-exam'         => 'Job Exam',
            'gat'              => 'GAT',
            'real-exam'        => 'Real Exam',
            'quiz'             => 'Quiz',
            'model-exam'       => 'Model Exam',
            'coc'              => 'COC',
            'freshman-exam'    => 'Freshman Exam',
        ];
    }

    protected function seedReferenceData(): void
    {
        if (! DB::table('roles')->exists()) {
            $this->seed(RolesAndPermissionsSeeder::class);
        }

        if (! DB::table('exam_categories')->exists()) {
            foreach ($this->examCategories() as $slug => $name) {
                ExamCategory::firstOrCreate(['slug' => $slug], ['name' => $name]);
            }
        }
    }
}
