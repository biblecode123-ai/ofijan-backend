<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentQuestionBankCountsTest extends TestCase
{
    use RefreshDatabase;

    private int $departmentId;
    private int $otherDepartmentId;
    private int $creatorId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $roleId = (int) Role::where('slug', 'student')->value('id');
        $this->creatorId = (int) DB::table('users')->insertGetId([
            'name' => 'Question Bank Creator',
            'email' => 'qb-creator-' . uniqid() . '@test.local',
            'password' => bcrypt('secret'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $collegeId = (int) DB::table('colleges')->insertGetId([
            'name' => 'Question Bank College ' . uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $categoryId = (int) DB::table('exam_categories')->insertGetId([
            'name' => 'Question Bank Category ' . uniqid(),
            'slug' => 'qb-' . uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->departmentId = $this->department($collegeId, $categoryId, 'Student Department');
        $this->otherDepartmentId = $this->department($collegeId, $categoryId, 'Other Department');
        $this->studentRoleId = $roleId;
    }

    private int $studentRoleId;

    private function department(int $collegeId, int $categoryId, string $name): int
    {
        return (int) DB::table('departments')->insertGetId([
            'name' => $name . ' ' . uniqid(),
            'college_id' => $collegeId,
            'exam_category_id' => $categoryId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function student(?int $departmentId = null): User
    {
        return User::factory()->create([
            'department_id' => $departmentId ?? $this->departmentId,
            'role_id' => $this->studentRoleId,
        ]);
    }

    private function course(int $departmentId, string $name): int
    {
        $courseId = (int) DB::table('courses')->insertGetId([
            'code' => 'QB-' . strtoupper(uniqid()),
            'name' => $name,
            'slug' => 'qb-course-' . uniqid(),
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('course_department')->insert([
            'course_id' => $courseId,
            'department_id' => $departmentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $courseId;
    }

    private function question(?int $courseId, ?string $difficulty, ?string $bloom, bool $approved = true, ?string $deletedAt = null): int
    {
        return (int) DB::table('questions')->insertGetId([
            'question_text' => 'Question ' . uniqid(),
            'question_type' => 'multiple_choice',
            'course_id' => $courseId,
            'difficulty' => $difficulty,
            'bloom_level' => $bloom,
            'approved' => $approved ? 1 : 0,
            'created_by' => $this->creatorId,
            'deleted_at' => $deletedAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function linkToDepartmentExam(int $questionId, int $departmentId): void
    {
        $categoryId = (int) DB::table('departments')->where('id', $departmentId)->value('exam_category_id');
        $examId = (int) DB::table('exams')->insertGetId([
            'exam_title' => 'Question Bank Exam ' . uniqid(),
            'category_id' => $categoryId,
            'department_id' => $departmentId,
            'total_time' => 30,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => $this->creatorId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $questionId,
            'order_number' => 1,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_course_difficulty_and_bloom_counts_all_reconcile_to_total(): void
    {
        $courseA = $this->course($this->departmentId, 'Course A');
        $courseB = $this->course($this->departmentId, 'Course B');
        $this->question($courseA, 'easy', 'remember');
        $this->question($courseA, 'medium', 'apply');
        $this->question($courseB, 'hard', 'analyze');

        $response = $this->actingAs($this->student(), 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();

        $data = $response->json('data');
        $this->assertSame(3, (int) $data['total']);
        $this->assertSame(3, collect($data['by_course'])->sum('total'));
        $this->assertSame(3, collect($data['by_difficulty'])->sum('count'));
        $this->assertSame(3, collect($data['by_bloom_level'])->sum('count'));
        $this->assertSame(3, collect($data['by_course'])->sum(fn ($course) => collect($course['by_difficulty'])->sum('count')));
        $this->assertSame(3, collect($data['by_course'])->sum(fn ($course) => collect($course['by_bloom_level'])->sum('count')));
    }

    public function test_student_only_sees_questions_assigned_to_their_department(): void
    {
        $ownCourse = $this->course($this->departmentId, 'Own Department Course');
        $otherCourse = $this->course($this->otherDepartmentId, 'Other Department Course');
        $ownQuestion = $this->question($ownCourse, 'easy', 'remember');
        $this->question($otherCourse, 'hard', 'evaluate');

        $response = $this->actingAs($this->student(), 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();

        $this->assertSame(1, (int) $response->json('data.total'));
        $this->assertSame('Own Department Course', $response->json('data.by_course.0.name'));
        $this->assertSame(1, (int) $response->json('data.by_course.0.total'));
    }

    public function test_unassigned_values_are_counted_and_unapproved_or_deleted_questions_are_excluded(): void
    {
        $unassigned = $this->question(null, null, null);
        $this->linkToDepartmentExam($unassigned, $this->departmentId);
        $this->question(null, 'easy', 'remember', false);
        $this->question(null, 'easy', 'remember', true, now()->toDateTimeString());

        $response = $this->actingAs($this->student(), 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();

        $data = $response->json('data');
        $this->assertSame(1, (int) $data['total']);
        $this->assertSame('Unassigned', $data['by_course'][0]['name']);
        $this->assertSame(1, (int) $data['by_difficulty'][0]['count']);
        $this->assertSame('Unassigned', $data['by_difficulty'][0]['name']);
        $this->assertSame('Unassigned', $data['by_bloom_level'][0]['name']);
        $this->assertSame('Unassigned', $data['by_course'][0]['by_difficulty'][0]['name']);
        $this->assertSame('Unassigned', $data['by_course'][0]['by_bloom_level'][0]['name']);
    }
}
