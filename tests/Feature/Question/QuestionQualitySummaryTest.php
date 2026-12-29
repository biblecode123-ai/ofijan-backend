<?php

namespace Tests\Feature\Question;

use App\Services\QuestionQuality\QuestionQualitySummaryService;
use App\Services\QuestionReview\QuestionReviewImportService;
use App\Services\QuestionReview\QuestionReviewPackageService;
use App\Models\Department;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Question\Concerns\BuildsQuestionSchema;
use Tests\TestCase;

/**
 * The quality dashboard counts each question once, by type-aware rules, and
 * keeps departments apart.
 */
class QuestionQualitySummaryTest extends TestCase
{
    use BuildsQuestionSchema;

    private array $q = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->buildQuestionSchema([
            '2026_12_17_000005_create_question_review_tables',
            '2026_12_17_000006_create_question_review_exports_table',
        ]);
        Cache::flush();
        $this->seedCurriculum();

        // 1. Complete, mapped to topic 3.
        $this->q['good'] = $this->makeQuestion('What is normal resting pulse?');
        // 2. No correct option, no explanation, course only (partially mapped).
        $this->q['noanswer'] = $this->makeQuestion('Which artery?', 1, null);
        DB::table('questions')->where('id', $this->q['noanswer'])->update(['course_id' => 1, 'explanation' => null]);
        DB::table('question_options')->where('question_id', $this->q['noanswer'])->update(['is_correct' => false]);
        // 3. Two correct answers on a single-answer type, unmapped, short explanation.
        $this->q['twocorrect'] = $this->makeQuestion('Name a pulse site.', 1, null);
        DB::table('questions')->where('id', $this->q['twocorrect'])->update(['explanation' => 'Wrist.']);
        DB::table('question_options')->where('question_id', $this->q['twocorrect'])->where('option_label', 'A')->update(['is_correct' => true]);
        // 4. Essay: no answer needed. Topic 11 is not in chapter 2: invalid place.
        $this->q['essay'] = DB::table('questions')->insertGetId(['question_text' => 'Describe BP measurement.', 'question_type' => 'essay', 'explanation' => 'A long enough model explanation for the essay question.', 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 11]);
        DB::table('exam_questions')->insert(['exam_id' => 1, 'question_id' => $this->q['essay']]);
        // 5. Fill in the blank with an answer, plus a second approved place.
        $this->q['blank'] = DB::table('questions')->insertGetId(['question_text' => 'Normal pulse is ___ bpm.', 'question_type' => 'blank', 'explanation' => 'Sixty to one hundred beats per minute in adults.', 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 4]);
        DB::table('exam_questions')->insert(['exam_id' => 1, 'question_id' => $this->q['blank']]);
        DB::table('blank_answers')->insert(['question_id' => $this->q['blank'], 'correct_answer' => '60-100']);
        DB::table('question_curriculum_mappings')->insert([
            ['question_id' => $this->q['blank'], 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 4, 'sub_topic_id' => null, 'location_key' => '1-2-4-0', 'role' => 'primary', 'status' => 'approved', 'source' => 'manual'],
            ['question_id' => $this->q['blank'], 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 3, 'sub_topic_id' => null, 'location_key' => '1-2-3-0', 'role' => 'secondary', 'status' => 'approved', 'source' => 'manual'],
            ['question_id' => $this->q['good'], 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 4, 'sub_topic_id' => 5, 'location_key' => '1-2-4-5', 'role' => 'secondary', 'status' => 'suggested', 'source' => 'ai'],
        ]);
        // Another department's question must never be counted for department 7.
        $this->q['other'] = DB::table('questions')->insertGetId(['question_text' => 'Other dept', 'question_type' => 'essay', 'course_id' => 9, 'chapter_id' => 10, 'topic_id' => 11]);
    }

    private function summary(array $filters = []): array
    {
        return app(QuestionQualitySummaryService::class)->summary($filters, true);
    }

    public function test_department_summary_counts_by_type_rules(): void
    {
        $s = $this->summary(['department_id' => 7]);

        $this->assertSame(5, $s['total']);
        $c = $s['completeness'];
        $this->assertSame(5, $c['with_text']);
        $this->assertSame(4, $c['answer_needed']);
        $this->assertSame(1, $c['answer_not_needed']);
        $this->assertSame(1, $c['missing_answer']);           // noanswer
        $this->assertSame(3, $c['options_apply']);            // three choice questions
        $this->assertSame(2, $c['invalid_options']);          // noanswer + twocorrect
        $this->assertSame(1, $c['missing_explanation']);

        $k = $s['classification'];
        $this->assertSame(2, $k['fully_mapped']);             // good, blank (essay's only place is invalid)
        $this->assertSame(1, $k['partially_mapped']);         // noanswer
        $this->assertSame(2, $k['unmapped']);                 // twocorrect, essay
        $this->assertSame([$this->q['blank']], array_column(app(QuestionQualitySummaryService::class)->questions(['department_id' => 7], 'multiple_places')['data'], 'id'));
        $this->assertSame(1, $k['multiple_places']);          // blank
        $this->assertSame(1, $k['invalid_places']);           // essay
        $this->assertSame(1, $k['places_awaiting_review']);   // good has a suggested place

        $this->assertSame(2, $s['verification']['short_explanation']); // good ('Because.') and twocorrect ('Wrist.')
        $this->assertSame(4, $s['verification']['unverified_answer']);
    }

    public function test_missing_difficulty_and_bloom_tags_are_counted_and_drillable(): void
    {
        DB::table('questions')->where('id', $this->q['noanswer'])->update([
            'difficulty' => null,
            'bloom_level' => null,
        ]);

        $summary = $this->summary(['department_id' => 7]);
        $this->assertGreaterThanOrEqual(1, $summary['completeness']['missing_difficulty']);
        $this->assertGreaterThanOrEqual(1, $summary['completeness']['missing_bloom_level']);

        $missingBloom = app(QuestionQualitySummaryService::class)->questions(
            ['department_id' => 7],
            'missing_bloom_level',
            1,
            25
        );
        $this->assertContains($this->q['noanswer'], array_column($missingBloom['data'], 'id'));
        $row = collect($missingBloom['data'])->firstWhere('id', $this->q['noanswer']);
        $this->assertNull($row['bloom_level']);
        $this->assertNull($row['difficulty']);
    }

    public function test_subtopics_with_fewer_than_ten_questions_are_flagged(): void
    {
        $ids = [];
        for ($i = 1; $i <= 9; $i++) {
            $ids[] = DB::table('questions')->insertGetId([
                'question_text' => "Underfilled subtopic question {$i}",
                'question_type' => 'essay',
                'course_id' => 1,
                'chapter_id' => 2,
                'topic_id' => 4,
                'sub_topic_id' => 5,
            ]);
        }

        $summary = $this->summary(['department_id' => 7]);
        $this->assertSame(9, $summary['completeness']['underfilled_subtopic']);
        $this->assertSame([['id' => 5, 'name' => 'Radial pulse', 'question_count' => 9]], $summary['underfilled_subtopics']);
        $drilldown = app(QuestionQualitySummaryService::class)->questions(
            ['department_id' => 7],
            'underfilled_subtopic',
            1,
            25
        );
        $this->assertSame(9, $drilldown['total']);
        $this->assertEqualsCanonicalizing($ids, array_column($drilldown['data'], 'id'));

        DB::table('questions')->insert([
            'question_text' => 'Tenth question completes the subtopic',
            'question_type' => 'essay',
            'course_id' => 1,
            'chapter_id' => 2,
            'topic_id' => 4,
            'sub_topic_id' => 5,
        ]);

        $complete = $this->summary(['department_id' => 7]);
        $this->assertSame(0, $complete['completeness']['underfilled_subtopic']);
        $this->assertSame([], $complete['underfilled_subtopics']);
    }

    public function test_global_summary_includes_every_department(): void
    {
        $this->assertSame(6, $this->summary()['total']);
        $this->assertSame(1, $this->summary(['department_id' => 8])['total']);
    }

    public function test_filters_by_topic_including_extra_places_and_type(): void
    {
        // Topic 3: good and twocorrect? No: good (own column) and blank (approved second place).
        $this->assertSame(2, $this->summary(['department_id' => 7, 'topic_id' => 3])['total']);
        $this->assertSame(1, $this->summary(['department_id' => 7, 'question_type' => 'essay'])['total']);
    }

    public function test_workflow_counts_follow_review_items_and_exports(): void
    {
        $dept = Department::findOrFail(7);
        $doc = app(QuestionReviewPackageService::class)->buildDocument($dept, [], 1);
        foreach ($doc['questions'] as &$e) {
            if ($e['question_id'] === $this->q['good']) {
                $e['proposed'] = ['action' => 'update', 'explanation' => 'A longer explanation of the resting pulse.'];
            } elseif ($e['question_id'] === $this->q['twocorrect']) {
                $e['proposed'] = ['action' => 'flag', 'quality_flags' => ['wrong_answer_key']];
            }
        }
        unset($e);
        $imports = app(QuestionReviewImportService::class);
        [$batch] = $imports->import($dept, $imports->readDocument(['manifest' => $doc['manifest'], 'questions' => $doc['questions']]), 1);
        $goodItem = DB::table('question_review_items')->where('batch_id', $batch->id)->where('question_id', $this->q['good'])->value('id');
        $imports->decide($batch, [$goodItem], 'approve', 1);

        $s = $this->summary(['department_id' => 7]);
        $w = $s['workflow'];
        $this->assertSame(1, $w['exported_packages']);
        $this->assertSame(5, $w['exported_questions']);
        $this->assertSame(1, $w['approved']);
        $this->assertSame(1, $w['batches']['in_review']);
        $this->assertGreaterThanOrEqual(1, $w['awaiting_approval']);
        $this->assertSame(1, $s['verification']['verified_answer']);
        $this->assertSame(1, $s['verification']['answer_needs_correction']); // flagged wrong answer key

        $byBatch = $this->summary(['department_id' => 7, 'batch_id' => $batch->id, 'review_status' => 'approved']);
        $this->assertSame(1, $byBatch['total']);
    }

    public function test_drill_down_lists_the_questions_for_a_metric(): void
    {
        $list = app(QuestionQualitySummaryService::class)->questions(['department_id' => 7], 'invalid_options', 1, 25);
        $this->assertSame(2, $list['total']);
        $this->assertEqualsCanonicalizing([$this->q['noanswer'], $this->q['twocorrect']], array_column($list['data'], 'id'));
        $this->assertSame('Which artery?', $list['data'][0]['preview']);
    }

    public function test_endpoints_are_admin_only_and_validate_filters(): void
    {
        $this->getJson('/api/v1/admin/question-quality/summary')->assertStatus(401);

        $student = new \App\Models\User();
        $student->id = 2;
        $role = new \App\Models\Role();
        $role->slug = 'student';
        $role->name = 'Student';
        $student->setRelation('role', $role);
        \Laravel\Sanctum\Sanctum::actingAs($student);
        $this->getJson('/api/v1/admin/question-quality/summary?department_id=7')->assertStatus(403);

        $admin = new \App\Models\User();
        $admin->id = 1;
        $adminRole = new \App\Models\Role();
        $adminRole->slug = 'admin';
        $adminRole->name = 'Admin';
        $admin->setRelation('role', $adminRole);
        \Laravel\Sanctum\Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/question-quality/summary?department_id=7&fresh=1')
            ->assertOk()->assertJsonPath('data.total', 5);
        $this->getJson('/api/v1/admin/question-quality/questions?department_id=7&metric=missing_answer')
            ->assertOk()->assertJsonPath('data.total', 1);
        $this->getJson('/api/v1/admin/question-quality/questions?metric=drop_table')->assertStatus(422);
        $this->getJson('/api/v1/admin/question-quality/summary?question_type=x;y')->assertStatus(422);
    }
}
