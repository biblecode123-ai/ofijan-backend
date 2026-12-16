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
 * Admin > Student Testimonials (ofijan-cms) and the homepage selection:
 * submit -> pending -> approve/reject -> feature (max 3, Exit Exam/GAT only)
 * -> homepage shows featured first, then other approved, never more than 3.
 */
class StudentTestimonialAdminTest extends TestCase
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
        StudentTestimonial::forgetSchemaCache();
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

    private string $base = '/api/v1/admin/student-testimonials';

    private function homepageIds(): array
    {
        return StudentTestimonial::homepageSelection()->pluck('id')->all();
    }

    public function test_full_workflow_from_submission_to_homepage(): void
    {
        $student = $this->student(['name' => 'Hana']);
        $this->actingAs($student, 'sanctum')->postJson('/api/v1/student/testimonials', [
            'testimonial' => 'The Exit Exam practice tests matched the real exam.',
            'rating' => 5,
            'course_or_exam' => 'Exit Exam',
        ])->assertStatus(201);
        $t = StudentTestimonial::query()->latest('id')->firstOrFail();

        $admin = $this->admin();
        $this->actingAs($admin, 'sanctum')->getJson($this->base . '?status=pending')
            ->assertOk()->assertJsonPath('data.0.id', $t->id)->assertJsonPath('data.0.status', 'pending');
        $this->assertSame([], $this->homepageIds());

        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$t->id}/approve")
            ->assertOk()->assertJsonPath('data.status', 'approved');
        $this->assertSame([$t->id], $this->homepageIds());

        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$t->id}/feature")
            ->assertOk()->assertJsonPath('data.is_featured', true);

        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$t->id}/reject")
            ->assertOk()->assertJsonPath('data.status', 'rejected')->assertJsonPath('data.is_featured', false);
        $this->assertSame([], $this->homepageIds());
        $this->getJson('/api/v1/testimonials/published')->assertOk()->assertJsonCount(0, 'data');

        $t->refresh();
        $this->assertSame($admin->id, (int) $t->reviewed_by);
    }

    public function test_only_admins_can_manage(): void
    {
        $t = $this->review(['is_approved' => false]);
        $this->getJson($this->base)->assertStatus(401);
        $this->actingAs($this->student(), 'sanctum')->getJson($this->base)->assertStatus(403);
        $this->actingAs($this->student(), 'sanctum')->postJson("{$this->base}/{$t->id}/approve")->assertStatus(403);
        $this->assertFalse((bool) $t->fresh()->is_approved);
    }

    public function test_feature_needs_approval_and_exit_exam_or_gat(): void
    {
        $admin = $this->admin();
        $pending = $this->review(['is_approved' => false]);
        $grade8 = $this->review(['course_or_exam' => 'Grade 8']);

        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$pending->id}/feature")->assertStatus(422);
        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$grade8->id}/feature")->assertStatus(422);
        $this->assertFalse((bool) $pending->fresh()->is_featured);
        $this->assertFalse((bool) $grade8->fresh()->is_featured);
    }

    public function test_at_most_three_featured(): void
    {
        $admin = $this->admin();
        $reviews = [];
        foreach (range(1, 4) as $i) {
            $reviews[] = $this->review(['testimonial' => "GAT review number {$i} with enough text.", 'course_or_exam' => 'GAT']);
        }
        foreach (array_slice($reviews, 0, 3) as $r) {
            $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$r->id}/feature")->assertOk();
        }
        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$reviews[3]->id}/feature")->assertStatus(422);
        $this->assertSame(3, StudentTestimonial::where('is_featured', true)->count());

        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$reviews[0]->id}/unfeature")->assertOk();
        $this->actingAs($admin, 'sanctum')->postJson("{$this->base}/{$reviews[3]->id}/feature")->assertOk();
    }

    public function test_homepage_puts_featured_first_then_fills_with_approved(): void
    {
        $old = $this->review(['testimonial' => 'Older featured Exit Exam review.', 'is_featured' => true]);
        $old->forceFill(['created_at' => now()->subDays(30)])->save();
        $new1 = $this->review(['testimonial' => 'Newest approved Exit Exam review.']);
        $new2 = $this->review(['testimonial' => 'Second approved GAT review.', 'course_or_exam' => 'GAT']);
        $new2->forceFill(['created_at' => now()->subDay()])->save();
        $this->review(['testimonial' => 'Third approved Exit review, oldest.', 'course_or_exam' => 'Exit Exam'])
            ->forceFill(['created_at' => now()->subDays(5)])->save();
        $this->review(['testimonial' => 'Pending review must not show.', 'is_approved' => false]);

        $this->assertSame([$old->id, $new1->id, $new2->id], $this->homepageIds());
    }

    public function test_empty_database_gives_empty_homepage(): void
    {
        $this->assertSame([], $this->homepageIds());
        $stats = $this->actingAs($this->admin(), 'sanctum')->getJson("{$this->base}/stats")->assertOk()->json('data');
        $this->assertSame(0, $stats['total']);
        $this->assertSame(3, $stats['featured_limit']);
    }

    public function test_stats_search_and_filters(): void
    {
        $this->review(['testimonial' => 'Approved review about accounting exit exam.', 'is_featured' => true]);
        $this->review(['testimonial' => 'Pending review text for the GAT.', 'is_approved' => false, 'course_or_exam' => 'GAT']);
        $this->review(['testimonial' => 'Rejected review text here please.', 'is_approved' => false, 'rejected_at' => now()]);
        $admin = $this->admin();

        $stats = $this->actingAs($admin, 'sanctum')->getJson("{$this->base}/stats")->json('data');
        $this->assertSame([3, 1, 1, 1, 1], [$stats['total'], $stats['pending'], $stats['approved'], $stats['rejected'], $stats['featured']]);

        $this->assertSame(1, $this->actingAs($admin, 'sanctum')->getJson("{$this->base}?status=rejected")->json('meta.total'));
        $this->assertSame(1, $this->actingAs($admin, 'sanctum')->getJson("{$this->base}?featured=1")->json('meta.total'));
        $this->assertSame(2, $this->actingAs($admin, 'sanctum')->getJson("{$this->base}?featured=0")->json('meta.total'));
        $this->assertSame(1, $this->actingAs($admin, 'sanctum')->getJson("{$this->base}?search=accounting")->json('meta.total'));
    }

    public function test_edit_keeps_the_original_words(): void
    {
        $t = $this->review(['testimonial' => 'Orginal wording with a typo in it.']);
        $admin = $this->admin();

        $this->actingAs($admin, 'sanctum')->patchJson("{$this->base}/{$t->id}", ['testimonial' => 'Original wording with a typo fixed.'])
            ->assertOk()->assertJsonPath('data.original_testimonial', 'Orginal wording with a typo in it.');
        $this->actingAs($admin, 'sanctum')->patchJson("{$this->base}/{$t->id}", ['testimonial' => 'Second edit of the same review text.'])->assertOk();

        $t->refresh();
        $this->assertSame('Orginal wording with a typo in it.', $t->original_testimonial);
        $this->assertSame($admin->id, (int) $t->edited_by);
        $this->actingAs($admin, 'sanctum')->patchJson("{$this->base}/{$t->id}", ['is_approved' => false])->assertStatus(422);
    }

    public function test_delete_is_soft(): void
    {
        $t = $this->review();
        $this->actingAs($this->admin(), 'sanctum')->deleteJson("{$this->base}/{$t->id}")->assertOk();
        $this->assertSoftDeleted('student_testimonials', ['id' => $t->id]);
        $this->assertSame([], $this->homepageIds());
    }
}
