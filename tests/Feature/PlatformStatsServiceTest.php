<?php

namespace Tests\Feature;

use App\Services\HomepageService;
use App\Services\PlatformStatsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PlatformStatsServiceTest extends TestCase
{
    use RefreshDatabase;

    public function refreshDatabase(): void
    {
        if (env('BI_SKIP_MIGRATE')) {
            $database = $this->app->make('db');
            $database->connection()->beginTransaction();
            $this->beforeApplicationDestroyed(function () use ($database) {
                $database->connection()->rollBack();
            });

            return;
        }

        parent::refreshDatabase();
    }

    private int $creatorId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $this->creatorId = (int) DB::table('users')->insertGetId([
            'name' => 'Platform Stats Creator',
            'email' => 'platform-stats-' . uniqid() . '@test.local',
            'password' => bcrypt('secret'),
            'role_id' => DB::table('roles')->where('slug', 'admin')->value('id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Cache::flush();
    }

    private function category(string $slug, array $overrides = []): int
    {
        return (int) DB::table('exam_categories')->insertGetId(array_merge([
            'name' => ucfirst($slug),
            'slug' => $slug,
            'status' => 'active',
            'is_active' => 1,
            'is_real_exam' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    private function exam(int $categoryId, ?string $audience = 'public', array $overrides = []): int
    {
        return (int) DB::table('exams')->insertGetId(array_merge([
            'exam_title' => 'Platform stats exam ' . uniqid(),
            'category_id' => $categoryId,
            'total_time' => 60,
            'passing_percentage' => 50,
            'is_active' => 1,
            'audience' => $audience,
            'created_by' => $this->creatorId,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    private function question(bool $approved): int
    {
        return (int) DB::table('questions')->insertGetId([
            'question_text' => 'Platform stats question ' . uniqid(),
            'question_type' => 'multiple_choice',
            'approved' => $approved ? 1 : 0,
            'created_by' => $this->creatorId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function attach(int $examId, int $questionId): void
    {
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $questionId,
            'order_number' => 1,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_public_department_counts_match_visible_platform_exam_inventory(): void
    {
        $category = $this->category('department-inventory-active', ['id' => 5]);
        $collegeId = (int) DB::table('colleges')->insertGetId([
            'name' => 'Inventory Test College',
            'abbreviation' => 'ITC',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $departmentId = (int) DB::table('departments')->insertGetId([
            'name' => 'Inventory Test Department',
            'college_id' => $collegeId,
            'exam_category_id' => $category,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->exam($category, 'public', ['department_id' => $departmentId]);
        $this->exam($category, 'premium', ['department_id' => $departmentId]);
        // Legacy NULL audience is public in the guest exam feed.
        $this->exam($category, null, ['department_id' => $departmentId]);
        $this->exam($category, 'tutorial', ['department_id' => $departmentId]);
        $this->exam($category, 'specific', ['department_id' => $departmentId]);
        $this->exam($category, 'public', ['department_id' => $departmentId, 'is_active' => 0]);
        $this->exam($category, 'public', ['department_id' => $departmentId, 'active_from' => now()->addDay()]);
        $this->exam($category, 'public', ['department_id' => $departmentId, 'active_until' => now()->subDay()]);

        $directory = app(HomepageService::class)->getPublicDepartments();
        $row = collect($directory)->firstWhere('id', $departmentId);

        $this->assertNotNull($row);
        $this->assertSame(3, $row['exams_count']);
        $this->assertSame(3, app(PlatformStatsService::class)->getVisibleExamCountsByDepartment()[$departmentId]);
        $this->assertSame(1, app(PlatformStatsService::class)->getStats()['exit_exam_departments']);

        $homepageDepartment = collect(app(HomepageService::class)->getPublicDepartments())
            ->firstWhere('id', $departmentId);
        $this->assertNotNull($homepageDepartment);
        $this->assertSame(3, $homepageDepartment['exams_count']);
    }

    public function test_question_inventory_counts_real_linked_records_without_approval_filter_and_excludes_ineligible_exams(): void
    {
        $activeCategory = $this->category('platform-stats-active');
        $publicExam = $this->exam($activeCategory, 'public');
        $premiumExam = $this->exam($activeCategory, 'premium');

        $unapprovedQuestion = $this->question(false);
        $approvedQuestion = $this->question(true);
        $orphanQuestion = $this->question(true);

        $this->attach($publicExam, $unapprovedQuestion);
        $this->attach($publicExam, $approvedQuestion);
        // The same question linked to two eligible exams is counted once.
        $this->attach($premiumExam, $unapprovedQuestion);

        $tutorialExam = $this->exam($activeCategory, 'tutorial');
        $this->attach($tutorialExam, $this->question(true));

        $assignedExam = $this->exam($activeCategory, 'specific');
        $this->attach($assignedExam, $this->question(true));

        $inactiveExam = $this->exam($activeCategory, 'public', ['is_active' => 0]);
        $this->attach($inactiveExam, $this->question(true));

        $scheduledExam = $this->exam($activeCategory, 'public', ['active_from' => now()->addDay()]);
        $this->attach($scheduledExam, $this->question(true));

        $hiddenCategory = $this->category('realexam', ['is_real_exam' => 1]);
        $hiddenExam = $this->exam($hiddenCategory, 'public');
        $this->attach($hiddenExam, $this->question(true));

        $inactiveCategory = $this->category('platform-stats-inactive', ['is_active' => 0]);
        $inactiveCategoryExam = $this->exam($inactiveCategory, 'public');
        $this->attach($inactiveCategoryExam, $this->question(true));

        $stats = app(PlatformStatsService::class)->getStats();

        $this->assertSame(2, $stats['total_exams']);
        $this->assertSame(2, $stats['total_questions']);
        $this->assertSame(1, $stats['total_categories']);
        $this->assertSame(3, DB::table('questions')->count());
    }
}
