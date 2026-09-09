<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\ExamCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Assign an exam_category_id to every department that is missing one.
 *
 * Classification is slug-based (never id-based) so it works under any
 * exam_categories taxonomy:
 *
 *   1. Each department name is matched against the rule table below
 *      (first match wins — e.g. "Freshman - Natural" is Freshman Exam,
 *      not Grade 12-natural).
 *   2. If the name matches nothing, the department's exam titles are
 *      tried (e.g. "Ethiopian LL.B National Exit Examination" → exit-exam).
 *   3. Anything still unmatched falls back to `exit-exam`, mirroring how
 *      production treats departmental exam prep; every fallback decision
 *      is reported so it can be reviewed.
 *
 * A rule that matches but whose category row does not exist yet gets the
 * category created (name + slug) instead of being skipped — so a fresh
 * environment converges on the production taxonomy.
 *
 * Idempotent: departments with a category already set are never touched,
 * and category rows are looked up by slug before creation. Run with:
 *
 *   php artisan db:seed --class=DepartmentCategorySeeder
 */
class DepartmentCategorySeeder extends Seeder
{
    /**
     * Rule table: category slug → regexes. ORDER IS THE PRIORITY ORDER —
     * the first rule (in this array order) whose regex matches the
     * department name (then exam titles) wins.
     *
     * @var array<string, list<string>>
     */
    private const RULES = [
        // Self-named school-level departments first (exact-ish, so
        // "Grade 12-natural" is not swallowed by a generic pattern).
        'grade-6'          => ['/^grade\s*[-–]?\s*6$/i'],
        'grade-8'          => ['/^grade\s*[-–]?\s*(7|8)$/i'], // no Grade 7 category exists → grouped with Grade 8
        // "Freshman - Natural/Social" must beat the natural/social rules below.
        'freshman-exam'    => ['/freshman/i'],
        // Require the "grade 12" context so departments like "Natural Resource
        // Management" or "Social Work" are not swept into these categories.
        'grade-12-natural' => ['/grade\s*12[^\n]*natural/i'],
        'grade-12-social'  => ['/grade\s*12[^\n]*social/i'],
        'job-exam'         => ['/^job\b/i'],
        'gat'              => ['/^gat\b/i'],
        'quiz'             => ['/\bquiz\b/i'],
        'model-exam'       => ['/\bmodel\b/i'],
        'real-exam'        => ['/real\s*exam/i'],
        'coc'              => ['/\bcoc\b/i'],
        // Broadest, fallback-ish rule last: exam titles often carry it.
        'exit-exam'        => ['/exit\s*exam/i', '/\bll\.?\s?b\b/i'],
    ];

    /** Category display names used when a slug has to be created. */
    private const NAMES = [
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

    public function run(): void
    {
        $categories = ExamCategory::query()->get()->keyBy('slug');

        $assigned = 0;
        $fallbacks = [];
        $bySlug = [];

        $departments = Department::query()
            ->whereNull('exam_category_id')
            ->orderBy('id')
            ->get(['id', 'name']);

        foreach ($departments as $department) {
            $slug = $this->matchName(trim((string) $department->name));

            if ($slug === null) {
                // No name rule matched — try the department's exam titles.
                $titles = DB::table('exams')
                    ->where('department_id', $department->id)
                    ->whereNull('deleted_at')
                    ->pluck('exam_title');

                foreach ($titles as $title) {
                    $slug = $this->matchName(trim((string) $title));
                    if ($slug !== null) {
                        break;
                    }
                }
            }

            $viaFallback = false;
            if ($slug === null) {
                $slug = 'exit-exam'; // documented fallback, reported below
                $viaFallback = true;
            }

            $category = $categories->get($slug);
            if (! $category) {
                $category = ExamCategory::create([
                    'name' => self::NAMES[$slug] ?? Str::headline($slug),
                    'slug' => $slug,
                ]);
                $categories->put($slug, $category);
                $this->command->line("Created missing category '{$category->name}' (slug: {$slug}).");
            }

            $department->forceFill(['exam_category_id' => $category->id])->save();
            $assigned++;
            $bySlug[$slug] = ($bySlug[$slug] ?? 0) + 1;

            if ($viaFallback) {
                $fallbacks[] = "{$department->id}:{$department->name}";
            }
        }

        foreach ($bySlug as $slug => $count) {
            $this->command->info("Assigned {$count} department(s) to '{$slug}'.");
        }

        if ($fallbacks !== []) {
            $this->command->warn(
                count($fallbacks) . ' department(s) had no name/exam match and were set to exit-exam — review: '
                . implode(', ', $fallbacks)
            );
        }

        $remaining = Department::query()->whereNull('exam_category_id')->count();
        $this->command->info("Done. Assigned {$assigned} department(s); {$remaining} still without a category.");
    }

    /** First rule (in priority order) whose regex matches the given text. */
    private function matchName(string $text): ?string
    {
        if ($text === '') {
            return null;
        }

        foreach (self::RULES as $slug => $patterns) {
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $text) === 1) {
                    return $slug;
                }
            }
        }

        return null;
    }
}
