<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;/**
 * Regression tests for the production failures observed on
 * ofijan.barakaagroplc.com:
 *
 *   1. GET /api/v1/exams/public        → 500  (withCount('questionsLegacy') — the
 *                                              relation does not exist on Exam)
 *   2. GET /api/v1/exams/public?category=... → 500 (same root cause)
 */

class PublicExamEndpointsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('exam_categories')) {
            $this->createTables();
            $this->seedData();
        }

        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    // ─── Table Creation ──────────────────────────────────────────

    private function createTables(): void
    {
        Schema::create('roles', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->boolean('email_verified')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('colleges', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('abbreviation')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('departments', function ($table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('college_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('courses', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exam_categories', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('category_name')->nullable();
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exams', function ($table) {
            $table->id();
            $table->string('exam_title');
            $table->string('academic_year')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('course_id')->nullable();
            $table->string('password')->nullable();
            $table->integer('total_time')->default(1440);
            $table->integer('passing_percentage')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(true);
            // The Exam model's creating hook derives audience from is_premium;
            // without this column every Exam::create() fails since the model
            // started persisting it (2026_08_13_143522 migration).
            $table->enum('audience', ['public', 'premium', 'tutorial', 'specific'])->default('public');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('questions', function ($table) {
            $table->id();
            $table->text('question_text');
            $table->string('question_type')->default('multiple_choice');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('exam_questions', function ($table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('question_id');
            $table->integer('order_number')->default(0);
            $table->integer('points')->default(1);
            $table->timestamps();
        });
    }

    // ─── Seeding ─────────────────────────────────────────────────

    private function seedData(): void
    {
        Role::create(['id' => 1, 'name' => 'Administrator', 'slug' => 'admin']);
        Role::create(['id' => 2, 'name' => 'Student', 'slug' => 'student']);
    }

    private function makeExam(string $title, string $categorySlug, int $questionCount = 0): Exam
    {
        $creator = User::create([
            'name'  => 'Exam Author',
            'email' => 'author_' . uniqid() . '@ofijan.com',
            'password' => bcrypt('password'),
            'role_id' => 1,
        ]);

        $category = ExamCategory::create([
            'name' => ucfirst(str_replace('-', ' ', $categorySlug)),
            'category_name' => ucfirst(str_replace('-', ' ', $categorySlug)),
            'slug' => $categorySlug,
        ]);

        $department = Department::create(['name' => 'Computer Science']);
        $course = Course::create(['name' => 'Algorithms', 'code' => 'CS201']);

        $exam = Exam::create([
            'exam_title'    => $title,
            'category_id'   => $category->id,
            'department_id' => $department->id,
            'course_id'     => $course->id,
            'total_time'    => 900,
            'created_by'    => $creator->id,
            'is_active'     => true,
            'is_premium'    => true,
            // The guest-facing public listing filters on audience
            // (EntitlementService); the model would otherwise derive
            // 'premium' from is_premium and hide the exam from this suite's
            // unauthenticated requests.
            'audience'      => 'public',
        ]);

        for ($i = 0; $i < $questionCount; $i++) {
            $question = Question::create([
                'question_text' => "Question {$i} for {$title}",
                'question_type' => 'multiple_choice',
            ]);
            DB::table('exam_questions')->insert([
                'exam_id'       => $exam->id,
                'question_id'   => $question->id,
                'order_number'  => $i,
                'points'        => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }

        return $exam;
    }

    // ─── Tests ───────────────────────────────────────────────────

    /** @test */
    public function public_exams_list_returns_200_with_counts()
    {
        $this->makeExam('Exit Exam One', 'exit-exam', 3);
        $this->makeExam('General Exam', 'entrance', 2);

        $response = $this->getJson('/api/v1/exams/public');

        $response->assertStatus(200);

        $data = collect($response->json('data'));
        $this->assertNotEmpty($data);

        // The per-item questions_count must be a real number, not null
        // (this used to be null because withCount read a non-existent
        // questionsLegacy relation and total_questions_count was never set).
        // SQLite returns counts as strings, so assert numeric, not int.
        foreach ($data as $item) {
            $this->assertIsNumeric($item['questions_count'], 'questions_count must be numeric, got: ' . var_export($item['questions_count'], true));
        }

        // And it must be the real count: the General Exam has 2 questions.
        $general = $data->firstWhere('exam_title', 'General Exam');
        $this->assertEquals(2, (int) $general['questions_count']);

        $titles = $data->pluck('exam_title')->all();
        $this->assertContains('General Exam', $titles);
    }

    /** @test */
    public function all_exams_catalogue_returns_question_counts_without_question_payload()
    {
        $exam = $this->makeExam('Catalogue Count Exam', 'entrance', 3);

        $response = $this->getJson('/api/v1/allexams?per_page=10');

        $response->assertOk();
        $row = collect($response->json('data'))->firstWhere('id', $exam->id);
        $this->assertNotNull($row);
        $this->assertEquals(3, (int) $row['questions_count']);
        $this->assertArrayNotHasKey('questions', $row);
    }

    /** @test */
    public function public_exams_filter_by_category_returns_200()
    {
        $this->makeExam('Entrance Two', 'entrance', 2);

        // Regression: with a category filter the handler used to 500 on
        // withCount('questionsLegacy').
        $response = $this->getJson('/api/v1/exams/public?category=entrance');

        $response->assertStatus(200);
        $this->assertIsArray($response->json('data'));
    }

    /** @test */
    public function public_exam_show_returns_200_with_count()
    {
        $exam = $this->makeExam('Detailed Exam', 'entrance', 4);

        // show() had the identical withCount('questionsLegacy') 500.
        $response = $this->getJson('/api/v1/exams/public/' . $exam->id);

        $response->assertStatus(200);
        $this->assertEquals(4, (int) $response->json('questions_count'));
    }

    /** @test */
    public function get_by_category_returns_200_with_counts()
    {
        // getByCategory had the same withCount('questionsLegacy') 500.
        $category = ExamCategory::create([
            'name'          => 'Biology',
            'category_name' => 'Biology',
            'slug'          => 'biology',
        ]);

        $creator = User::create([
            'name'     => 'Exam Author',
            'email'    => 'author_cat_' . uniqid() . '@ofijan.com',
            'password' => bcrypt('password'),
            'role_id'  => 1,
        ]);

        $exam = Exam::create([
            'exam_title'  => 'Categorized Exam',
            'category_id' => $category->id,
            'total_time'  => 600,
            'created_by'  => $creator->id,
            'is_active'   => true,
            'is_premium'  => true,
            'audience'    => 'public',
        ]);

        for ($i = 0; $i < 2; $i++) {
            $question = Question::create([
                'question_text' => 'Cat Q ' . $i,
                'question_type' => 'multiple_choice',
            ]);
            DB::table('exam_questions')->insert([
                'exam_id'      => $exam->id,
                'question_id'  => $question->id,
                'order_number' => $i,
                'points'       => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        $response = $this->getJson('/api/v1/exams/public/category/biology');

        $response->assertStatus(200);

        $data = collect($response->json('data'));
        $this->assertNotEmpty($data);
        $this->assertEquals(2, (int) $data->first()['questions_count']);
        // The aggregate sum must also be populated (sums the questions_count alias).
        $this->assertEquals(2, (int) $response->json('questions_count'));
        $this->assertTrue($data->first()['is_active']);
        $this->assertTrue($data->first()['is_premium']);
        $this->assertSame('public', $data->first()['audience']);

        $inactive = Exam::create([
            'exam_title' => 'Inactive Categorized Exam',
            'category_id' => $category->id,
            'total_time' => 600,
            'created_by' => $creator->id,
            'is_active' => false,
            'is_premium' => false,
            'audience' => 'public',
        ]);

        $refreshed = $this->getJson('/api/v1/exams/public/category/biology');
        $refreshed->assertOk();
        $this->assertNotContains(
            $inactive->id,
            collect($refreshed->json('data'))->pluck('id')->all()
        );
    }
    
    /** @test */
    public function free_only_category_listing_excludes_premium_password_and_inactive_exams()
    {
        $category = ExamCategory::create([
            'name' => 'NGAT',
            'category_name' => 'NGAT',
            'slug' => 'ngat-free-only',
        ]);
        $creator = User::create([
            'name' => 'Exam Author',
            'email' => 'author_free_' . uniqid() . '@ofijan.com',
            'password' => bcrypt('password'),
            'role_id' => 1,
        ]);

        $free = Exam::create([
            'exam_title' => 'Free NGAT practice',
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'is_active' => true,
            'is_premium' => false,
            'audience' => 'public',
        ]);
        Exam::create([
            'exam_title' => 'Premium NGAT preview',
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'is_active' => true,
            'is_premium' => true,
            'audience' => 'public',
        ]);
        Exam::create([
            'exam_title' => 'Password protected NGAT',
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'is_active' => true,
            'is_premium' => false,
            'audience' => 'public',
            'password' => 'secret',
        ]);
        Exam::create([
            'exam_title' => 'Inactive NGAT',
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'is_active' => false,
            'is_premium' => false,
            'audience' => 'public',
        ]);

        $response = $this->getJson('/api/v1/exams/public/category/' . $category->id . '?free_only=1');
        $response->assertOk();
        $rows = collect($response->json('data'));
        $this->assertSame([$free->id], $rows->pluck('id')->all());
        $this->assertFalse($rows->first()['is_premium']);
        $this->assertTrue($rows->first()['is_active']);
        $this->assertSame('public', $rows->first()['audience']);
    }

    /** @test */
    public function national_gat_exams_are_visible_across_departments_but_exit_exams_remain_isolated()
    {
        $studentDepartment = Department::create(['name' => 'Computer Science']);
        $otherDepartment = Department::create(['name' => 'Accounting']);

        $author = User::create([
            'name' => 'Exam Author',
            'email' => 'gat_author_' . uniqid() . '@ofijan.com',
            'password' => bcrypt('password'),
            'role_id' => 1,
        ]);



        $gat = ExamCategory::create([
            'name' => 'National Graduate Admission Test (NGAT)',
            'category_name' => 'National Graduate Admission Test (NGAT)',
            'slug' => 'ngat',
        ]);
        $exit = ExamCategory::create([
            'name' => 'Exit Exam',
            'category_name' => 'Exit Exam',
            'slug' => 'exit-exam',
        ]);

        $gatExam = Exam::create([
            'exam_title' => 'NGAT National Model Exam',
            'category_id' => $gat->id,
            'department_id' => $otherDepartment->id, // legacy assignment must not hide national GAT
            'total_time' => 60,
            'created_by' => $author->id,
            'is_active' => true,
            'is_premium' => false,
            'audience' => 'public',
        ]);

        Exam::create([
            'exam_title' => 'Accounting Exit Exam',
            'category_id' => $exit->id,
            'department_id' => $otherDepartment->id,
            'total_time' => 60,
            'created_by' => $author->id,
            'is_active' => true,
            'is_premium' => false,
            'audience' => 'public',
        ]);

        // Guest catalogue requests use the same category/department scope;
        // a national GAT exam must be discoverable even when a legacy row has
        // a department_id, while department-specific Exit Exam rows stay hidden.
        $gatResponse = $this->getJson('/api/v1/exams/public/category/' . $gat->id);
        $gatResponse->assertOk();
        $this->assertContains(
            $gatExam->id,
            collect($gatResponse->json('data'))->pluck('id')->all()
        );

        $exitResponse = $this->getJson('/api/v1/exams/public/category/' . $exit->id);
        $exitResponse->assertOk();
        $this->assertNotContains(
            'Accounting Exit Exam',
            collect($exitResponse->json('data'))->pluck('exam_title')->all()
        );
    }
}
