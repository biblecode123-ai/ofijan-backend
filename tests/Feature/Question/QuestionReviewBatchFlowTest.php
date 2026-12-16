<?php

namespace Tests\Feature\Question;

use App\Models\Department;
use App\Models\QuestionCurriculumMapping;
use App\Models\QuestionReviewBatch;
use App\Models\QuestionReviewItem;
use App\Models\QuestionRevision;
use App\Services\QuestionReview\QuestionReviewImportService;
use App\Services\QuestionReview\QuestionReviewPackageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\Feature\Question\Concerns\BuildsQuestionSchema;
use Tests\TestCase;

/**
 * Export a department package, fill it like an AI tool would, upload it,
 * and approve. Nothing changes a question until it is approved.
 */
class QuestionReviewBatchFlowTest extends TestCase
{
    use BuildsQuestionSchema;

    private int $departmentId;
    private array $q = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->buildQuestionSchema(['2026_12_17_000005_create_question_review_tables']);
        $this->departmentId = $this->seedCurriculum();
        $this->q['good'] = $this->makeQuestion('What is normal resting pulse?');
        $this->q['bad'] = $this->makeQuestion('Which artery is used for pulse?');
        $this->q['same'] = $this->makeQuestion('What measures blood pressure?');
        $this->q['later'] = $this->makeQuestion('Name a pulse site.');
        $this->q['real'] = $this->makeQuestion('Protected real exam question', 2);
        // A question from another department must never be touched.
        $this->q['other'] = DB::table('questions')->insertGetId(['question_text' => 'Other dept', 'question_type' => 'essay', 'course_id' => 9, 'chapter_id' => 10, 'topic_id' => 11]);
    }

    private function department(): Department
    {
        return Department::findOrFail($this->departmentId);
    }

    private function exportDoc(array $filters = []): array
    {
        return app(QuestionReviewPackageService::class)->buildDocument($this->department(), $filters, 1);
    }

    /** Fill the exported questions the way an AI tool would. */
    private function filled(array $doc): array
    {
        foreach ($doc['questions'] as &$entry) {
            $id = $entry['question_id'];
            if ($id === $this->q['good']) {
                $options = $entry['options'];
                $options[1]['text'] = '60 to 100 beats per minute';
                $entry['proposed'] = [
                    'action' => 'update',
                    'question_text' => 'What is the normal resting pulse for an adult?',
                    'options' => $options,
                    'difficulty' => 'medium',
                    'places' => [['topic_id' => 4, 'sub_topic_id' => 5, 'role' => 'secondary', 'confidence' => 0.8]],
                    'confidence' => 0.9,
                    'note' => 'Clearer wording.',
                ];
            } elseif ($id === $this->q['bad']) {
                // Topic 11 belongs to another department.
                $entry['proposed'] = ['action' => 'update', 'places' => [['topic_id' => 11, 'role' => 'secondary']]];
            } elseif ($id === $this->q['later']) {
                $entry['proposed'] = ['action' => 'update', 'explanation' => 'The radial artery at the wrist.'];
            }
        }
        unset($entry);
        $doc['questions'][] = ['question_id' => $this->q['other'], 'proposed' => ['action' => 'update', 'question_text' => 'Hacked']];

        return ['manifest' => $doc['manifest'], 'questions' => $doc['questions']];
    }

    public function test_export_has_the_department_questions_without_protected_ones(): void
    {
        $doc = $this->exportDoc();

        $this->assertSame(QuestionReviewPackageService::PACKAGE_TYPE, $doc['manifest']['type']);
        $ids = array_column($doc['questions'], 'question_id');
        $this->assertSame([$this->q['good'], $this->q['bad'], $this->q['same'], $this->q['later']], $ids);
        $this->assertNotContains($this->q['real'], $ids);
        $this->assertNotContains($this->q['other'], $ids);
        $this->assertSame(1, $doc['manifest']['counts']['protected_questions_left_out']);
        $this->assertSame(1, $doc['curriculum']['courses'][0]['course_id']);
        $this->assertNull($doc['questions'][0]['proposed']);
        $this->assertSame('B', collect($doc['questions'][0]['options'])->firstWhere('is_correct', true)['label']);
        $this->assertStringContainsString('proposed', $doc['instructions']);

        $paged = $this->exportDoc(['per_page' => 3, 'page' => 2]);
        $this->assertSame([$this->q['later']], array_column($paged['questions'], 'question_id'));
        $this->assertSame(2, $paged['manifest']['page']['of']);
    }

    public function test_upload_review_and_approve(): void
    {
        $service = app(QuestionReviewImportService::class);
        $doc = $this->exportDoc();

        // Someone edits a question after the export: its suggestion is stale.
        DB::table('questions')->where('id', $this->q['later'])->update(['question_text' => 'Name one pulse site.']);

        $package = $service->readDocument($this->filled($doc), 'filled.json');

        $preview = $service->preview($this->department(), $package);
        $this->assertSame([], $preview['file_errors']);
        $this->assertSame(5, $preview['summary']['questions_in_file']);
        $this->assertSame(2, $preview['summary']['with_errors']);
        $this->assertSame(1, $preview['summary']['stale']);
        // Preview saves nothing.
        $this->assertSame(0, QuestionReviewBatch::count());
        $this->assertSame('What is normal resting pulse?', DB::table('questions')->where('id', $this->q['good'])->value('question_text'));

        [$batch, $created] = $service->import($this->department(), $package, 1);
        $this->assertTrue($created);
        $this->assertSame(4, $batch->total_items);
        $this->assertSame(1, $batch->unchanged_items);
        $this->assertSame(2, $batch->error_items);

        // Uploading the same file again creates nothing new.
        [$again, $createdAgain] = $service->import($this->department(), $package, 1);
        $this->assertFalse($createdAgain);
        $this->assertSame($batch->id, $again->id);
        $this->assertSame(4, QuestionReviewItem::count());

        // A different file with the same batch code is refused.
        $changed = $this->filled($doc);
        $changed['questions'][0]['proposed']['note'] = 'Different';
        try {
            $service->import($this->department(), $service->readDocument($changed), 1);
            $this->fail('A reused batch code should be refused.');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('already uploaded', collect($e->errors())->flatten()->first());
        }

        // Still nothing applied.
        $this->assertSame('What is normal resting pulse?', DB::table('questions')->where('id', $this->q['good'])->value('question_text'));
        $goodItem = QuestionReviewItem::where('question_id', $this->q['good'])->sole();
        $this->assertSame('proposed', QuestionRevision::find($goodItem->revision_id)->status);

        $result = $service->approveAllEligible($batch, 1);
        $this->assertSame(1, $result['approved']);

        $good = DB::table('questions')->where('id', $this->q['good'])->first();
        $this->assertSame('What is the normal resting pulse for an adult?', $good->question_text);
        $this->assertSame('medium', $good->difficulty);
        $this->assertSame('60 to 100 beats per minute', DB::table('question_options')->where('question_id', $this->q['good'])->where('option_label', 'B')->value('option_text'));
        // Option ids are kept, so old answers still point at the right option.
        $this->assertSame(4, DB::table('question_options')->where('question_id', $this->q['good'])->count());
        $revision = QuestionRevision::find($goodItem->revision_id);
        $this->assertSame('approved', $revision->status);
        $this->assertSame($revision->id, (int) $good->current_revision_id);
        $this->assertTrue(QuestionCurriculumMapping::where('question_id', $this->q['good'])->where('topic_id', 4)->where('sub_topic_id', 5)->where('status', 'approved')->exists());

        // Errors and the other department's question were not applied.
        $this->assertSame('Other dept', DB::table('questions')->where('id', $this->q['other'])->value('question_text'));
        $this->assertSame('invalid', QuestionReviewItem::where('question_id', $this->q['bad'])->value('status'));

        // The stale one waits for a one-by-one approval.
        $staleItem = QuestionReviewItem::where('question_id', $this->q['later'])->sole();
        $this->assertSame('pending', $staleItem->status);
        $refused = $service->decide($batch, [$staleItem->id], 'approve', 1, false);
        $this->assertSame(0, $refused['done']);
        $ok = $service->decide($batch, [$staleItem->id], 'approve', 1, true, 'Checked by hand');
        $this->assertSame(1, $ok['done']);
        $this->assertSame('The radial artery at the wrist.', DB::table('questions')->where('id', $this->q['later'])->value('explanation'));

        $batch->refresh();
        $this->assertSame(0, $batch->pending_items);
        $this->assertSame(2, $batch->approved_items);
        $this->assertSame('completed', $batch->status);
    }

    public function test_reject_leaves_the_question_alone(): void
    {
        $service = app(QuestionReviewImportService::class);
        [$batch] = $service->import($this->department(), $service->readDocument($this->filled($this->exportDoc())), 1);
        $item = QuestionReviewItem::where('question_id', $this->q['good'])->sole();

        $service->decide($batch, [$item->id], 'reject', 1, false, 'Not better');

        $this->assertSame('What is normal resting pulse?', DB::table('questions')->where('id', $this->q['good'])->value('question_text'));
        $this->assertSame('rejected', QuestionRevision::find($item->revision_id)->status);
        $this->assertSame('rejected', $item->fresh()->status);
        // Approving after a rejection is refused.
        $this->assertSame(0, $service->decide($batch, [$item->id], 'approve', 1)['done']);
    }

    public function test_package_for_another_department_is_refused(): void
    {
        $service = app(QuestionReviewImportService::class);
        $doc = $this->filled($this->exportDoc());
        $doc['manifest']['department']['id'] = 8;
        $preview = $service->preview($this->department(), $service->readDocument($doc));

        $this->assertNotEmpty($preview['file_errors']);
    }

    public function test_options_count_change_and_two_correct_answers_are_errors(): void
    {
        $service = app(QuestionReviewImportService::class);
        $doc = $this->exportDoc();
        $doc['questions'][0]['proposed'] = ['options' => array_slice($doc['questions'][0]['options'], 0, 3)];
        $two = $doc['questions'][1]['options'];
        $two[0]['is_correct'] = true;
        $doc['questions'][1]['proposed'] = ['options' => $two];

        $preview = $service->preview($this->department(), $service->readDocument(['manifest' => $doc['manifest'], 'questions' => $doc['questions']]));
        $byId = collect($preview['items'])->keyBy('question_id');
        $this->assertStringContainsString('Adding or removing options', $byId[$this->q['good']]['errors'][0]);
        $this->assertStringContainsString('exactly one correct', $byId[$this->q['bad']]['errors'][0]);
    }

    public function test_script_markup_in_ai_text_is_an_error(): void
    {
        $service = app(QuestionReviewImportService::class);
        $doc = $this->exportDoc();
        $doc['questions'][0]['proposed'] = ['question_text' => 'Pulse <img src=x onerror=alert(1)>'];
        $options = $doc['questions'][1]['options'];
        $options[0]['text'] = '<script>steal()</script>';
        $doc['questions'][1]['proposed'] = ['options' => $options];
        $doc['questions'][2]['proposed'] = ['explanation' => 'Onset = 3 days, only = 2 doses, <b>bold</b> is fine.'];

        $preview = $service->preview($this->department(), $service->readDocument(['manifest' => $doc['manifest'], 'questions' => $doc['questions']]));
        $byId = collect($preview['items'])->keyBy('question_id');
        $this->assertStringContainsString('script or event-handler', $byId[$this->q['good']]['errors'][0]);
        $this->assertStringContainsString('script or event-handler', $byId[$this->q['bad']]['errors'][0]);
        $this->assertEmpty($byId[$this->q['same']]['errors']);

        foreach (['javascript:alert(1)', '<iframe src=x>', '<A HREF="#" OnClick = "x">'] as $bad) {
            $this->assertTrue(QuestionReviewImportService::hasUnsafeMarkup($bad), $bad);
        }
    }

    public function test_zip_export_can_be_read_back(): void
    {
        if (! class_exists(\ZipArchive::class)) {
            $this->markTestSkipped('No zip extension.');
        }
        $zip = app(QuestionReviewPackageService::class)->buildZip($this->department(), [], 1);
        $archive = new \ZipArchive();
        $this->assertTrue($archive->open($zip['path']) === true);
        $names = [];
        for ($i = 0; $i < $archive->numFiles; $i++) {
            $names[] = $archive->getNameIndex($i);
        }
        $archive->close();
        sort($names);
        $this->assertSame(['AI_INSTRUCTIONS.md', 'curriculum.json', 'manifest.json', 'questions.json'], $names);

        $upload = new \Illuminate\Http\UploadedFile($zip['path'], 'package.zip', 'application/zip', null, true);
        $package = app(QuestionReviewImportService::class)->readUpload($upload);
        $this->assertCount(4, $package['questions']);
        $this->assertSame(QuestionReviewPackageService::PACKAGE_TYPE, $package['manifest']['type']);
        @unlink($zip['path']);
    }

    public function test_admin_endpoints_work_end_to_end(): void
    {
        $admin = new \App\Models\User();
        $admin->id = 1;
        $role = new \App\Models\Role();
        $role->slug = 'admin';
        $role->name = 'Admin';
        $admin->setRelation('role', $role);
        \Laravel\Sanctum\Sanctum::actingAs($admin);
        $base = '/api/v1/admin/question-review';

        $this->getJson("{$base}/departments/7/export/summary")
            ->assertOk()->assertJsonPath('data.questions', 4)->assertJsonPath('data.protected_questions_left_out', 1);

        $doc = $this->getJson("{$base}/departments/7/export?format=json")->assertOk()->json();
        $filled = $this->filled($doc);

        $this->postJson("{$base}/departments/7/preview", $filled)->assertOk()->assertJsonPath('data.summary.with_errors', 2);
        $batchId = $this->postJson("{$base}/departments/7/import", $filled)->assertCreated()->json('data.batch.id');
        $this->postJson("{$base}/departments/7/import", $filled)->assertOk()->assertJsonPath('data.created', false);

        $this->getJson("{$base}/batches?department_id=7")->assertOk()->assertJsonPath('data.data.0.id', $batchId);
        $this->getJson("{$base}/batches/{$batchId}")->assertOk()->assertJsonPath('data.total_items', 4);
        $items = $this->getJson("{$base}/batches/{$batchId}/items?status=pending")->assertOk()->json('data.data');
        $good = collect($items)->firstWhere('question_id', $this->q['good']);
        $this->assertNotNull($good);

        $detail = $this->getJson("{$base}/batches/{$batchId}/items/{$good['id']}")->assertOk()->json('data');
        $this->assertContains('question_text', $detail['changed_fields']);
        $this->assertSame('What is the normal resting pulse for an adult?', $detail['proposed']['question_text']);

        $this->postJson("{$base}/batches/{$batchId}/decide", ['item_ids' => [$good['id']], 'decision' => 'approve'])
            ->assertOk()->assertJsonPath('data.done', 1);
        $this->assertSame('What is the normal resting pulse for an adult?', DB::table('questions')->where('id', $this->q['good'])->value('question_text'));

        $this->postJson("{$base}/batches/{$batchId}/cancel")->assertOk()->assertJsonPath('data.status', 'cancelled');
        $this->postJson("{$base}/batches/{$batchId}/approve-all")->assertStatus(422);
        $this->postJson("{$base}/departments/7/import", ['manifest' => ['type' => 'nope'], 'questions' => [['question_id' => 1]]])->assertStatus(422);
    }
}
