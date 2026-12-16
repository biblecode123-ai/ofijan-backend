<?php

namespace Tests\Feature\ShortNote;

use App\Models\Department;
use App\Models\Role;
use App\Models\StudyMaterial;
use App\Models\StudyMaterialRevision;
use App\Models\User;
use App\Services\ShortNote\ShortNoteFinder;
use App\Services\ShortNote\ShortNotePackageService;
use App\Services\ShortNote\ShortNoteWorkflowService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Sanctum;
use Tests\Feature\Question\Concerns\BuildsQuestionSchema;
use Tests\TestCase;

/**
 * Short notes: places inside the department, draft → review → published,
 * revision history, JSON import that never publishes, and students seeing
 * only published notes.
 */
class ShortNoteWorkflowTest extends TestCase
{
    use BuildsQuestionSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buildQuestionSchema(['2026_12_17_000005_create_question_review_tables']);
        foreach (['study_material_places', 'study_material_revisions', 'study_materials', 'audience_assignments', 'users'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->unsignedBigInteger('department_id')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('audience_assignments', function (Blueprint $t) {
            $t->id();
            $t->string('audienceable_type');
            $t->unsignedBigInteger('audienceable_id');
            $t->unsignedBigInteger('user_id');
            $t->timestamps();
        });
        Schema::create('study_materials', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('type')->default('other');
            $t->string('level')->nullable();
            $t->string('status')->nullable()->default('published');
            $t->string('material_type')->nullable();
            $t->unsignedBigInteger('department_id')->nullable();
            $t->unsignedBigInteger('course_id')->nullable();
            $t->unsignedBigInteger('chapter_id')->nullable();
            $t->unsignedBigInteger('topic_id')->nullable();
            $t->unsignedBigInteger('sub_topic_id')->nullable();
            $t->longText('content')->nullable();
            $t->longText('extracted_content')->nullable();
            $t->longText('cleaned_content')->nullable();
            $t->string('file_path')->nullable();
            $t->string('material_url')->nullable();
            $t->unsignedBigInteger('created_by')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_premium')->default(false);
            $t->string('audience')->default('public');
            $t->timestamps();
        });
        (require database_path('migrations/2026_12_17_000007_create_short_note_workflow_tables.php'))->up();
        ShortNoteWorkflowService::resetAvailability();
        $this->seedCurriculum();
        DB::table('users')->insert([['id' => 1, 'name' => 'Admin'], ['id' => 2, 'name' => 'Teacher'], ['id' => 3, 'name' => 'Student']]);
    }

    private function user(int $id, string $role, ?int $departmentId = null): User
    {
        $user = new User();
        $user->id = $id;
        $user->department_id = $departmentId;
        $r = new Role();
        $r->slug = $role;
        $r->name = ucfirst($role);
        $user->setRelation('role', $r);

        return $user;
    }

    private function note(array $attrs = []): StudyMaterial
    {
        $note = new StudyMaterial();
        $note->forceFill($attrs + [
            'title' => 'Pulse basics', 'type' => 'short_note', 'status' => 'draft', 'content' => '<p>Count for 60 seconds.</p>',
            'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 4, 'is_active' => true, 'audience' => 'public',
        ])->save();

        return $note->fresh();
    }

    private function workflow(): ShortNoteWorkflowService
    {
        return app(ShortNoteWorkflowService::class);
    }

    public function test_places_stay_inside_the_department_and_the_primary_one_fills_the_note_columns(): void
    {
        $note = $this->note();

        try {
            $this->workflow()->setPlaces($note, [['topic_id' => 11]], 1);   // Pharmacy topic
            $this->fail('A place from another department was accepted.');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('not part of', collect($e->errors())->flatten()->first());
        }
        try {
            $this->workflow()->setPlaces($note, [['topic_id' => 3, 'sub_topic_id' => 5]], 1);   // subtopic 5 is in topic 4
            $this->fail('A broken chain was accepted.');
        } catch (ValidationException $e) {
            $this->assertNotEmpty($e->errors());
        }

        $places = $this->workflow()->setPlaces($note, [
            ['topic_id' => 3],
            ['sub_topic_id' => 5, 'role' => 'primary'],
            ['topic_id' => 3],                 // repeated
            ['chapter_id' => 2],
        ], 1);

        $this->assertCount(3, $places);
        $this->assertSame('primary', $places[0]['role']);
        $this->assertSame(5, $places[0]['sub_topic_id']);
        $this->assertSame('Fundamentals › Vital signs › Pulse › Radial pulse', $places[0]['label']);
        $note->refresh();
        $this->assertSame([1, 2, 4, 5, 'sub_topic'], [(int) $note->course_id, (int) $note->chapter_id, (int) $note->topic_id, (int) $note->sub_topic_id, $note->level]);
        // Baseline + the places change.
        $this->assertSame(2, StudyMaterialRevision::where('study_material_id', $note->id)->count());
    }

    public function test_draft_goes_to_review_and_only_an_admin_publishes(): void
    {
        $note = $this->note();
        Sanctum::actingAs($this->user(2, 'teacher'));
        $this->postJson("/api/v1/admin/short-notes/{$note->id}/publish")->assertStatus(403);
        $this->postJson("/api/v1/admin/short-notes/{$note->id}/submit", ['note' => 'Ready'])
            ->assertOk()->assertJsonPath('data.status', 'in_review');
        $this->postJson("/api/v1/admin/short-notes/{$note->id}/submit")->assertStatus(422);
        $this->getJson('/api/v1/admin/short-notes/queue?status=in_review')->assertOk()->assertJsonPath('data.total', 1);

        Sanctum::actingAs($this->user(1, 'admin'));
        $this->postJson("/api/v1/admin/short-notes/{$note->id}/return")->assertStatus(422);  // a reason is required
        $this->postJson("/api/v1/admin/short-notes/{$note->id}/return", ['note' => 'Add the normal range'])
            ->assertOk()->assertJsonPath('data.status', 'draft');
        $this->postJson("/api/v1/admin/short-notes/{$note->id}/publish", ['note' => 'Checked'])
            ->assertOk()->assertJsonPath('data.status', 'published');
        $note->refresh();
        $this->assertSame(1, (int) $note->reviewed_by);
        $this->assertNotNull($note->reviewed_at);

        // A teacher can't move a published note's places.
        Sanctum::actingAs($this->user(2, 'teacher'));
        $this->putJson("/api/v1/admin/short-notes/{$note->id}/places", ['places' => [['topic_id' => 3]]])->assertStatus(403);

        Sanctum::actingAs($this->user(1, 'admin'));
        $show = $this->getJson("/api/v1/admin/short-notes/{$note->id}/workflow")->assertOk();
        $this->assertSame('Admin', $show->json('data.note.reviewer.name'));
        // Status changes alone don't add a content revision.
        $this->assertCount(1, $show->json('data.revisions'));
        $this->postJson("/api/v1/admin/short-notes/{$note->id}/archive")->assertOk()->assertJsonPath('data.status', 'archived');
    }

    public function test_a_note_without_text_or_place_cannot_be_published(): void
    {
        $note = $this->note(['content' => '<p> </p>', 'course_id' => null, 'chapter_id' => null, 'topic_id' => null]);
        try {
            $this->workflow()->publish($note, 1);
            $this->fail('An empty note was published.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('content', $e->errors());
            $this->assertArrayHasKey('places', $e->errors());
        }
    }

    public function test_edits_are_kept_as_revisions_and_an_old_one_can_be_restored(): void
    {
        $note = $this->note(['status' => 'published']);
        Sanctum::actingAs($this->user(2, 'teacher'));
        $this->putJson("/api/v1/study-materials/{$note->id}", ['content' => '<p>Changed by a teacher</p>'])->assertStatus(403);

        Sanctum::actingAs($this->user(1, 'admin'));
        $this->putJson("/api/v1/study-materials/{$note->id}", ['content' => '<p>Count for a full minute.</p>'])->assertOk();
        $this->putJson("/api/v1/study-materials/{$note->id}", ['title' => 'Pulse basics'])->assertOk();   // no change, no revision

        $revisions = StudyMaterialRevision::where('study_material_id', $note->id)->orderBy('revision_number')->get();
        $this->assertSame(['original', 'manual'], $revisions->pluck('source')->all());
        $this->assertStringContainsString('60 seconds', $revisions[0]->content);

        $this->postJson("/api/v1/admin/short-notes/{$note->id}/revisions/{$revisions[0]->id}/apply")->assertOk();
        $note->refresh();
        $this->assertStringContainsString('60 seconds', $note->content);
        $this->assertSame('published', $note->status);
        $this->assertSame(3, (int) $note->revision_number);
    }

    public function test_staff_other_than_admin_asking_to_publish_sends_the_note_for_review(): void
    {
        Sanctum::actingAs($this->user(2, 'teacher'));
        $id = $this->postJson('/api/v1/study-materials', [
            'title' => 'BP cuff sizes', 'type' => 'short_note', 'status' => 'published', 'course_id' => 1,
            'chapter_id' => 2, 'topic_id' => 3, 'content' => '<p>Use the right cuff.</p>',
        ])->assertStatus(201)->json('data.id');

        $note = StudyMaterial::find($id);
        $this->assertSame('in_review', $note->status);
        $this->assertSame(1, DB::table('study_material_places')->where('study_material_id', $id)->count());
    }

    public function test_students_and_guests_see_only_published_notes(): void
    {
        $published = $this->note(['status' => 'published', 'department_id' => null, 'course_id' => null, 'chapter_id' => null, 'topic_id' => null, 'title' => 'Open note']);
        $draft = $this->note(['status' => 'draft', 'department_id' => null, 'course_id' => null, 'chapter_id' => null, 'topic_id' => null, 'title' => 'Draft note']);
        $review = $this->note(['status' => 'in_review', 'department_id' => null, 'course_id' => null, 'chapter_id' => null, 'topic_id' => null, 'title' => 'Review note']);

        $titles = collect($this->getJson('/api/v1/study-materials?type=short_note')->assertOk()->json('data'))->pluck('title')->all();
        $this->assertSame(['Open note'], $titles);
        $this->getJson("/api/v1/study-materials/{$draft->id}")->assertStatus(404);
        $this->getJson("/api/v1/study-materials/{$review->id}")->assertStatus(404);
        $this->getJson("/api/v1/study-materials/{$published->id}")->assertOk();

        Sanctum::actingAs($this->user(1, 'admin'));
        $this->assertCount(3, $this->getJson('/api/v1/study-materials?type=short_note')->assertOk()->json('data'));
        $this->getJson("/api/v1/study-materials/{$draft->id}")->assertOk();
    }

    public function test_finder_matches_notes_by_place_level_and_skips_unpublished_and_other_departments(): void
    {
        $topicNote = $this->note(['status' => 'published', 'title' => 'Pulse topic']);                       // topic 4
        $subNote = $this->note(['status' => 'published', 'title' => 'Radial', 'sub_topic_id' => 5]);          // subtopic 5
        $this->note(['status' => 'draft', 'title' => 'Draft pulse']);
        $this->note(['status' => 'published', 'title' => 'Other dept', 'department_id' => 8]);
        $bpNote = $this->note(['status' => 'published', 'title' => 'BP', 'topic_id' => 3]);
        // The BP note also covers topic 4 through a second place.
        $this->workflow()->setPlaces($bpNote, [['topic_id' => 3], ['topic_id' => 4]], 1, false);

        $student = $this->user(3, 'student', 7);
        $found = app(ShortNoteFinder::class)->forPlaceSets([
            'radial' => [['course_id' => 1, 'chapter_id' => 2, 'topic_id' => 4, 'sub_topic_id' => 5]],
            'pulse' => [['course_id' => 1, 'chapter_id' => 2, 'topic_id' => 4, 'sub_topic_id' => null]],
            'none' => [['course_id' => 9, 'chapter_id' => 10, 'topic_id' => 11, 'sub_topic_id' => null]],
        ], $student, 5);

        $this->assertSame([$subNote->id, $topicNote->id, $bpNote->id], array_column($found['radial'], 'id'));
        $this->assertSame('subtopic', $found['radial'][0]['match_level']);
        $this->assertSame([$topicNote->id, $bpNote->id], array_column($found['pulse'], 'id'));   // subtopic note is narrower: not shown
        $this->assertSame([], $found['none']);
    }

    public function test_import_adds_drafts_proposes_changes_to_published_notes_and_is_repeatable(): void
    {
        $dept = Department::find(7);
        $published = $this->note(['status' => 'published', 'title' => 'Live note']);
        $draft = $this->note(['status' => 'draft', 'title' => 'Old draft']);
        $foreign = $this->note(['status' => 'draft', 'title' => 'Pharmacy', 'department_id' => 8, 'course_id' => 9, 'chapter_id' => 10, 'topic_id' => 11]);

        $export = app(ShortNotePackageService::class)->export($dept);
        $this->assertSame('ofijan.short_notes.v1', $export['schema']);
        $this->assertEqualsCanonicalizing([$published->id, $draft->id], array_column($export['notes'], 'id'));
        $this->assertSame('Fundamentals', $export['curriculum'][0]['name']);

        $file = [
            'schema' => 'ofijan.short_notes.v1',
            'department' => ['id' => 7],
            'notes' => [
                ['title' => 'New note', 'content' => '<p>Brand new</p>', 'learning_objectives' => 'Know the range', 'places' => [['topic_id' => 3], ['sub_topic_id' => 5]]],
                ['id' => $draft->id, 'title' => 'Old draft', 'content' => '<p>Rewritten draft</p>', 'places' => [['topic_id' => 4]]],
                ['id' => $published->id, 'title' => 'Live note', 'content' => '<p>Proposed text</p>', 'places' => [['topic_id' => 4]]],
            ],
        ];

        Sanctum::actingAs($this->user(2, 'teacher'));
        $this->postJson('/api/v1/admin/short-notes/departments/7/import', $file)->assertStatus(403);

        Sanctum::actingAs($this->user(1, 'admin'));
        $bad = $file;
        $bad['notes'][] = ['id' => $foreign->id, 'title' => 'Pharmacy', 'content' => 'x', 'places' => [['topic_id' => 11]]];
        $bad['notes'][] = ['title' => 'Bad', 'content' => '<p>Hi</p><script>alert(1)</script>', 'places' => [['topic_id' => 3]]];
        $bad['notes'][] = ['title' => 'Wrong place', 'content' => 'Text', 'places' => [['topic_id' => 11]]];
        $preview = $this->postJson('/api/v1/admin/short-notes/departments/7/import/preview', $bad)->assertOk()->json('data');
        $this->assertFalse($preview['ok']);
        $this->assertSame(3, $preview['summary']['error']);
        $this->assertSame(['create', 'update', 'propose'], array_slice(array_column($preview['rows'], 'action'), 0, 3));
        $this->postJson('/api/v1/admin/short-notes/departments/7/import', $bad)->assertStatus(422);
        $this->assertSame(3, StudyMaterial::count());

        $result = $this->postJson('/api/v1/admin/short-notes/departments/7/import', $file)->assertOk()->json('data');
        $this->assertCount(1, $result['created']);
        $new = StudyMaterial::find($result['created'][0]);
        $this->assertSame('draft', $new->status);
        $this->assertSame(2, DB::table('study_material_places')->where('study_material_id', $new->id)->count());
        $this->assertStringContainsString('Rewritten', $draft->fresh()->content);
        $this->assertStringContainsString('60 seconds', $published->fresh()->content);   // unchanged until an admin applies it
        $this->assertSame('published', $published->fresh()->status);
        $proposal = StudyMaterialRevision::where('study_material_id', $published->id)->where('status', 'proposed')->first();
        $this->assertNotNull($proposal);

        // The same file again changes nothing.
        $again = $this->postJson('/api/v1/admin/short-notes/departments/7/import', $file)->assertOk()->json('data');
        $this->assertSame([[], []], [$again['created'], $again['updated']]);
        $this->assertSame(1, StudyMaterialRevision::where('study_material_id', $published->id)->where('status', 'proposed')->count());
        $this->assertSame(4, StudyMaterial::count());

        // Admin applies the proposal.
        $this->postJson("/api/v1/admin/short-notes/{$published->id}/revisions/{$proposal->id}/apply")->assertOk();
        $this->assertStringContainsString('Proposed text', $published->fresh()->content);
        $this->assertSame('accepted', $proposal->fresh()->status);
    }

    public function test_related_questions_share_a_place_with_the_note(): void
    {
        $note = $this->note(['status' => 'published']);   // topic 4
        $inTopic = $this->makeQuestion('Radial pulse site?', 1, 4);
        $this->makeQuestion('BP cuff?', 1, 3);
        $mapped = $this->makeQuestion('Mapped later', 1, 3);
        DB::table('question_curriculum_mappings')->insert(['question_id' => $mapped, 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2,
            'topic_id' => 4, 'sub_topic_id' => null, 'location_key' => '1-2-4-0', 'role' => 'secondary', 'status' => 'approved', 'source' => 'manual']);

        Sanctum::actingAs($this->user(1, 'admin'));
        $ids = collect($this->getJson("/api/v1/admin/short-notes/{$note->id}/related-questions")->assertOk()->json('data.items'))->pluck('id')->all();
        $this->assertEqualsCanonicalizing([$inTopic, $mapped], $ids);

        Sanctum::actingAs($this->user(3, 'student', 7));
        $this->getJson("/api/v1/admin/short-notes/{$note->id}/related-questions")->assertStatus(403);
    }
}
