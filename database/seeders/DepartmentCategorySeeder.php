<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\ExamCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Assign an exam_category_id to every department that is missing one.
 *
 * Classification is slug-based (never id-based) so it works under any
 * exam_categories taxonomy, and resolves in four stages:
 *
 *   1. EXPLICIT PINS — department name → category slug from OVERRIDES
 *      below, reviewed and pinned by hand. This covers every university
 *      department that used to land on the silent exit-exam fallback, so
 *      any future fallback hit is a genuinely unknown name worth a look.
 *   2. Name rules — each department name is matched against RULES
 *      (first match wins — e.g. "Freshman - Natural" is Freshman Exam,
 *      not Grade 12-natural).
 *   3. Exam titles — if the name matches nothing, the department's exam
 *      titles are tried (e.g. "Ethiopian LL.B National Exit Examination"
 *      → exit-exam).
 *   4. Fallback — anything still unmatched is set to `exit-exam` and
 *      reported loudly so the list of unknown names stays visible.
 *
 * A rule that matches but whose category row does not exist yet gets the
 * category created (name + slug) instead of being skipped — so a fresh
 * environment converges on the production taxonomy.
 *
 * Idempotent: departments with a category already set are never touched
 * (a manual admin recategorization wins over any pin), and category rows
 * are looked up by slug before creation. Run with:
 *
 *   php artisan db:seed --class=DepartmentCategorySeeder
 */
class DepartmentCategorySeeder extends Seeder
{
    /**
     * Explicit name → category-slug pins, applied before any rule.
     *
     * Audited from the live department list (2026-09): these are the
     * university departments that previously hit the silent exit-exam
     * fallback. All of them are undergraduate programs with a national
     * exit exam in the Ethiopian system, so exit-exam is the deliberate,
     * reviewed pin — but each one is now visible here and can be changed
     * individually without touching the rule engine.
     *
     * Keys are normalized names (lowercase, whitespace-collapsed) and
     * intentionally preserve source-data typos so the pins keep matching
     * ("Managment", "Egineering", "ad" instead of "and").
     *
     * @var array<string, string>
     */
    private const OVERRIDES = [
        // Engineering & technology
        'civil engineering'                                            => 'exit-exam',
        'mechanical egineering'                                        => 'exit-exam', // source typo of "Engineering"
        'electrical and computer engineering'                          => 'exit-exam',
        'chemical engineering'                                         => 'exit-exam',
        'water resource ad irrigation engineering'                     => 'exit-exam', // source typo of "and"
        'surveying engineering'                                        => 'exit-exam',
        'construction technology and management'                       => 'exit-exam',
        'engineering drawing and design'                               => 'exit-exam',
        // Computing & information
        'computer science'                                             => 'exit-exam',
        'information science'                                          => 'exit-exam',
        'information systems'                                          => 'exit-exam',
        'gis (geographic information systems)'                         => 'exit-exam',
        // Natural & formal sciences
        'physics'                                                      => 'exit-exam',
        'chemistry'                                                    => 'exit-exam',
        'biology'                                                      => 'exit-exam',
        'bsc mathematics'                                              => 'exit-exam',
        'statistics'                                                   => 'exit-exam',
        'environmental science'                                        => 'exit-exam',
        'bsc biotechnology'                                            => 'exit-exam',
        // Agriculture & natural resources
        'agricultural economics'                                       => 'exit-exam',
        'forestry'                                                     => 'exit-exam',
        'plant science'                                                => 'exit-exam',
        'horticulture'                                                 => 'exit-exam',
        'biodiversity conservation and ecotourism'                     => 'exit-exam',
        'natural resource management'                                  => 'exit-exam',
        'rural development and agricultural extension'                 => 'exit-exam',
        'animal and range science'                                     => 'exit-exam',
        // Health sciences
        'medicine'                                                     => 'exit-exam',
        'pharmacy'                                                     => 'exit-exam',
        'nursing'                                                      => 'exit-exam',
        'midwifery'                                                    => 'exit-exam',
        'public health officer'                                        => 'exit-exam',
        'medical laboratory'                                           => 'exit-exam',
        'gynecology'                                                   => 'exit-exam',
        // Business & economics
        'economics'                                                    => 'exit-exam',
        'developmental economics'                                      => 'exit-exam',
        'accounting'                                                   => 'exit-exam',
        'management || business administration || business management' => 'exit-exam',
        'marketing managment'                                          => 'exit-exam', // source typo of "Management"
        'tourism managment'                                            => 'exit-exam', // source typo of "Management"
        // Social sciences & humanities
        'history'                                                      => 'exit-exam',
        'history and heritage management'                              => 'exit-exam',
        'sociology'                                                    => 'exit-exam',
        'psychology'                                                   => 'exit-exam',
        'geography and environmental study'                            => 'exit-exam',
        'journalism and communication'                                 => 'exit-exam',
        'civics and ethical studies'                                   => 'exit-exam',
        'law'                                                          => 'exit-exam',
        'sport science'                                                => 'exit-exam',
        // Languages & literature
        'afaan oromo and literature'                                   => 'exit-exam',
        'amharic language and literature'                              => 'exit-exam',
        'english language and literature'                              => 'exit-exam',
        'english'                                                      => 'exit-exam',
        // Education & community development
        'adult education and community development'                    => 'exit-exam',
        'life long learning and community development'                 => 'exit-exam',
        'educational planning and manegment'                           => 'exit-exam', // source typo of "Management"
    ];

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
        $pinned = 0;
        $fallbacks = [];
        $bySlug = [];

        $departments = Department::query()
            ->whereNull('exam_category_id')
            ->orderBy('id')
            ->get(['id', 'name']);

        foreach ($departments as $department) {
            $name = trim((string) $department->name);
            $viaPin = false;
            $viaFallback = false;

            // 1. Explicit pin (reviewed, see OVERRIDES).
            $slug = self::OVERRIDES[$this->normalizeName($name)] ?? null;
            if ($slug !== null) {
                $viaPin = true;
            }

            // 2. Name rules.
            if ($slug === null) {
                $slug = $this->matchName($name);
            }

            // 3. Exam titles.
            if ($slug === null) {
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

            // 4. Fallback — reported so unknown names stay visible.
            if ($slug === null) {
                $slug = 'exit-exam';
                $viaFallback = true;
            }

            $category = $this->resolveCategory($categories, $slug);

            $department->forceFill(['exam_category_id' => $category->id])->save();
            $assigned++;
            $bySlug[$slug] = ($bySlug[$slug] ?? 0) + 1;

            if ($viaPin) {
                $pinned++;
            }

            if ($viaFallback) {
                $fallbacks[] = "{$department->id}:{$department->name}";
            }
        }

        foreach ($bySlug as $slug => $count) {
            $this->command->info("Assigned {$count} department(s) to '{$slug}'.");
        }

        if ($pinned > 0) {
            $this->command->info("Applied {$pinned} explicit pin(s) from the OVERRIDES table.");
        }

        if ($fallbacks !== []) {
            $this->command->warn(
                count($fallbacks) . ' department(s) had no pin/name/exam match and were set to exit-exam — review: '
                . implode(', ', $fallbacks)
            );
        }

        $remaining = Department::query()->whereNull('exam_category_id')->count();
        $this->command->info("Done. Assigned {$assigned} department(s); {$remaining} still without a category.");
    }

    /**
     * First rule (in priority order) whose regex matches the given text.
     */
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

    /**
     * Normalized lookup key for pin matching: lowercase, whitespace-collapsed
     * (also trims, so source-data trailing spaces do not break the match).
     */
    private function normalizeName(string $name): string
    {
        return mb_strtolower((string) preg_replace('/\s+/u', ' ', $name));
    }

    /**
     * Look a category up by slug, creating the row if the taxonomy lacks it.
     */
    private function resolveCategory(Collection $categories, string $slug): ExamCategory
    {
        $category = $categories->get($slug);
        if (! $category) {
            $category = ExamCategory::create([
                'name' => self::NAMES[$slug] ?? Str::headline($slug),
                'slug' => $slug,
            ]);
            $categories->put($slug, $category);
            $this->command->line("Created missing category '{$category->name}' (slug: {$slug}).");
        }

        return $category;
    }
}
