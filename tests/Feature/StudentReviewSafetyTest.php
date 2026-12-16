<?php

namespace Tests\Feature;

use App\Models\StudentTestimonial;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Student reviews ("What our students say"):
 *  - a student can't approve or feature their own review by adding fields
 *  - "anonymous" reviews don't carry the student's name or picture
 *  - the public lists don't expose which account wrote a review
 *  - the full list, including unapproved reviews, is admin-only
 *  - page size is capped
 *  - the homepage shows only Exit Exam and GAT reviews
 */
class StudentReviewSafetyTest extends TestCase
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
        try {
            $this->beforeRefreshingDatabase();
            $this->usingInMemoryDatabase()
                ? $this->refreshInMemoryDatabase()
                : $this->refreshTestDatabase();
            $this->afterRefreshingDatabase();
        } catch (QueryException) {
            $this->markTestSkipped('Migrations not compatible with ' . DB::getDriverName() . ' — requires MySQL');
        } catch (\BadMethodCallException) {
            $this->markTestSkipped('SQLite cannot drop foreign keys during migrations — requires MySQL');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        Cache::flush();
    }

    private function roleId(string $slug): int
    {
        return (int) DB::table('roles')->where('slug', $slug)->value('id');
    }

    private function student(array $attrs = []): User
    {
        return User::factory()->create(array_merge(['role_id' => $this->roleId('student')], $attrs));
    }

    private function admin(): User
    {
        return User::factory()->create(['role_id' => $this->roleId('admin')]);
    }

    private function review(array $attrs = []): StudentTestimonial
    {
        $student = $this->student();
        $t = new StudentTestimonial();
        $t->forceFill(array_merge([
            'student_id' => $student->id,
            'testimonial' => 'Practising past Exit Exam questions helped me a lot.',
            'rating' => 5,
            'student_name' => 'Test Student',
            'course_or_exam' => 'Exit Exam',
            'is_approved' => true,
            'is_featured' => false,
        ], $attrs))->save();

        return $t;
    }

    public static function submitRoutes(): array
    {
        return [
            'student testimonials' => ['/api/v1/student/testimonials'],
            'feedback' => ['/api/v1/feedback'],
        ];
    }

    /** @dataProvider submitRoutes */
    public function test_student_cannot_approve_or_feature_own_review(string $url): void
    {
        $student = $this->student(['name' => 'Real Name']);

        $this->actingAs($student, 'sanctum')->postJson($url, [
            'testimonial' => 'The GAT practice tests were close to the real thing.',
            'rating' => 4,
            'course_or_exam' => 'GAT',
            'is_approved' => true,
            'is_featured' => true,
            'student_id' => 999999,
        ])->assertStatus(201);

        $row = StudentTestimonial::query()->latest('id')->firstOrFail();
        $this->assertFalse((bool) $row->is_approved);
        $this->assertFalse((bool) $row->is_featured);
        $this->assertSame($student->id, (int) $row->student_id);
        $this->assertSame('Real Name', $row->student_name);
    }

    public function test_anonymous_review_hides_name_and_picture(): void
    {
        $student = $this->student(['name' => 'Real Name']);

        $this->actingAs($student, 'sanctum')->postJson('/api/v1/student/testimonials', [
            'testimonial' => 'Good practice for the Exit Exam in my department.',
            'rating' => 5,
            'course_or_exam' => 'Exit Exam',
            'is_anonymous' => true,
            'student_name' => 'Real Name',
        ])->assertStatus(201);

        $row = StudentTestimonial::query()->latest('id')->firstOrFail();
        $this->assertSame(StudentTestimonial::ANONYMOUS_NAME, $row->student_name);
        $this->assertNull($row->student_avatar);
    }

    public function test_public_list_does_not_expose_the_account(): void
    {
        $this->review();

        $res = $this->getJson('/api/v1/testimonials/published')->assertOk();
        $first = $res->json('data.0');
        $this->assertNotNull($first);
        $this->assertArrayNotHasKey('student_id', $first);
        $this->assertArrayNotHasKey('student', $first);
    }

    public function test_full_list_with_unapproved_reviews_is_admin_only(): void
    {
        $this->review(['is_approved' => false, 'testimonial' => 'Not approved yet, should stay private.']);

        $this->getJson('/api/v1/feedbacks/all')->assertStatus(401);
        $this->actingAs($this->student(), 'sanctum')->getJson('/api/v1/feedbacks/all')->assertStatus(403);
        $this->actingAs($this->admin(), 'sanctum')->getJson('/api/v1/feedbacks/all')->assertOk();
    }

    public function test_page_size_is_capped(): void
    {
        $res = $this->getJson('/api/v1/testimonials/published?per_page=100000')->assertOk();
        $this->assertSame(StudentTestimonial::MAX_PER_PAGE, (int) $res->json('meta.per_page'));
    }

    public function test_homepage_shows_only_exit_exam_and_gat_reviews(): void
    {
        $this->review(['course_or_exam' => 'Exit Exam', 'testimonial' => 'Exit exam review text here.']);
        $this->review(['course_or_exam' => 'NGAT', 'testimonial' => 'NGAT review text here, helpful.']);
        $this->review(['course_or_exam' => 'Grade 8', 'testimonial' => 'Grade 8 review should be hidden.']);
        $this->review(['course_or_exam' => 'gaming mode', 'testimonial' => 'Gaming mode review is off topic.']);

        $service = app(\App\Services\HomepageService::class);
        $method = new \ReflectionMethod($service, 'getPublishedTestimonials');
        $method->setAccessible(true);
        $exams = array_column($method->invoke($service), 'course_or_exam');

        sort($exams);
        $this->assertSame(['Exit Exam', 'NGAT'], $exams);
    }
}
