<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\StudentWeeklyReport;
use App\Models\Topic;
use App\Models\User;
use App\Services\Analytics\ValidAnswers;
use App\Services\StudentCoverageInsightService;
use App\Services\Question\QuestionMappingService;
use App\Services\StudentDifficultyInsightService;
use App\Services\StudentMasteryInsightService;
use App\Services\StudentMistakeInsightService;
use App\Services\StudentPeerComparisonInsightService;
use App\Services\StudentReadinessInsightService;
use App\Services\StudentWeeklyReportDeliveryService;
use App\Services\StudentWeeklyReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Telegram\Concerns\SeedsReferenceData;
use Tests\TestCase;

class ValidAnswersTest extends TestCase
{
    use RefreshDatabase;
    use SeedsReferenceData;

    private User $student;
    private ?int $examId = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedReferenceData();
        $this->student = User::factory()->student()->create();
    }

    private function course(string $name): int
    {
        return DB::table('courses')->insertGetId(['code' => uniqid(), 'name' => $name, 'is_active' => true]);
    }

    private function question(array $attributes = []): Question
    {
        $question = Question::factory()->create($attributes + ['approved' => true, 'question_type' => 'mcq']);
        QuestionOption::factory()->create(['question_id' => $question->id, 'is_correct' => true]);

        return $question;
    }

    private function answer(Question $question, ?bool $correct, ?Carbon $at = null, array $attributes = [], ?User $student = null): void
    {
        $attempt = ExamAttempt::factory()->create(['user_id' => ($student ?? $this->student)->id, 'exam_id' => $this->examId ??= Exam::factory()->create()->id]);
        DB::table('student_answers')->insert($attributes + [
            'attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'selected_option_id' => $question->options()->value('id'),
            'is_correct' => $correct,
            'answered_at' => ($at ?? now())->copy()->utc(),
        ]);
    }

    private function quizAnswer(?Carbon $at = null): void
    {
        $quiz = DB::table('standalone_quizzes')->insertGetId($this->required('standalone_quizzes', ['created_by' => $this->student->id]));
        $question = DB::table('standalone_quiz_questions')->insertGetId($this->required('standalone_quiz_questions', ['quiz_id' => $quiz]));
        $attempt = DB::table('standalone_quiz_attempts')->insertGetId($this->required('standalone_quiz_attempts', ['quiz_id' => $quiz, 'user_id' => $this->student->id]));
        DB::table('standalone_quiz_answers')->insert($this->required('standalone_quiz_answers', [
            'attempt_id' => $attempt, 'question_id' => $question, 'is_correct' => true, 'answered_at' => $at ?? now(),
        ]));
    }

    /** Fills columns that have no default, so the test does not depend on unrelated ones. */
    private function required(string $table, array $values = []): array
    {
        foreach (DB::select("show columns from {$table}") as $column) {
            if (array_key_exists($column->Field, $values) || $column->Null === 'YES' || $column->Default !== null || $column->Extra === 'auto_increment') {
                continue;
            }
            $values[$column->Field] = match (true) {
                (bool) preg_match("/^enum\('([^']+)/", $column->Type, $match) => $match[1],
                (bool) preg_match('/int|decimal/', $column->Type) => 1,
                (bool) preg_match('/date|time/', $column->Type) => now(),
                default => uniqid(),
            };
        }

        return $values;
    }

    /** @test */
    public function skipped_ungraded_view_only_and_unapproved_answers_do_not_count(): void
    {
        $this->answer($this->question(), true);
        $this->answer($this->question(), false, null, ['selected_option_id' => null]);
        $this->answer($this->question(), null);
        $this->answer($this->question(['question_type' => 'view_only']), false);
        $this->answer($this->question(['approved' => false]), false);

        $this->assertCount(1, app(ValidAnswers::class)->forStudent($this->student->id));
    }

    /** @test */
    public function mastery_uses_the_latest_answer_and_needs_ten_questions(): void
    {
        $changed = $this->question();
        $this->answer($changed, false, now()->subDays(2));
        $this->answer($changed, true, now()->subDay());
        foreach (range(1, 8) as $_) {
            $this->answer($this->question(), true);
        }
        $nine = app(StudentMasteryInsightService::class)->studentMastery($this->student->id);
        $this->assertSame([9, null, 'Insufficient evidence'], [$nine['answered'], $nine['mastery'], $nine['status']]);

        $this->answer($this->question(), false);
        $ten = $this->app->make(StudentMasteryInsightService::class)->studentMastery($this->student->id);
        $this->assertSame([10, 90.0], [$ten['answered'], (float) $ten['mastery']]);
    }

    /** @test */
    public function a_standalone_quiz_does_not_break_mastery_and_counts_as_activity(): void
    {
        $this->answer($this->question(), true);
        $this->quizAnswer();

        $this->assertSame(1, app(StudentMasteryInsightService::class)->studentMastery($this->student->id)['answered']);
        [$start, $end] = app(StudentWeeklyReportService::class)->periodFor(now());
        $this->assertSame(1, app(StudentWeeklyReportService::class)->generateForAll($start, $end));
        $report = StudentWeeklyReport::firstOrFail()->payload;
        $this->assertSame([2, 2, ValidAnswers::CALCULATION_VERSION], [$report['questions_attempted'], $report['correct'], $report['calculation_version']]);
    }

    /** @test */
    public function strongest_course_is_the_most_accurate_not_the_most_answered(): void
    {
        [$busy, $good] = [$this->course('Busy'), $this->course('Good')];
        foreach (range(1, 8) as $i) {
            $this->answer($this->question(['course_id' => $busy]), $i <= 2);
        }
        foreach (range(1, 5) as $_) {
            $this->answer($this->question(['course_id' => $good]), true);
        }
        $service = app(StudentWeeklyReportService::class);
        $report = $service->generateForStudent($this->student->id, ...$service->periodFor(now()))->payload;

        $this->assertSame([$good, $busy], [$report['strongest_course_id'], $report['weakest_course_id']]);
    }

    /** @test */
    public function a_week_runs_from_monday_to_sunday_in_ethiopian_time(): void
    {
        $service = app(StudentWeeklyReportService::class);
        [$start, $end] = $service->periodFor(Carbon::parse('2026-12-23', 'Africa/Addis_Ababa'));
        $this->answer($this->question(), true, Carbon::parse('2026-12-20 23:59', 'Africa/Addis_Ababa'));
        $this->answer($this->question(), true, Carbon::parse('2026-12-21 00:01', 'Africa/Addis_Ababa'));
        $this->answer($this->question(), true, Carbon::parse('2026-12-27 23:59', 'Africa/Addis_Ababa'));
        $this->answer($this->question(), true, Carbon::parse('2026-12-28 00:01', 'Africa/Addis_Ababa'));

        $this->assertSame(['2026-12-21', '2026-12-27'], [$start->toDateString(), $end->toDateString()]);
        $report = $service->generateForStudent($this->student->id, $start, $end);
        $this->assertSame(2, $report->payload['questions_attempted']);
        $this->assertFalse($report->payload['enough_activity']);
        $this->assertNull($report->payload['improvement_vs_previous']);

        // A saved report never changes.
        $this->answer($this->question(), true, Carbon::parse('2026-12-22 10:00', 'Africa/Addis_Ababa'));
        $this->assertSame(2, $service->generateForStudent($this->student->id, $start, $end)->payload['questions_attempted']);
    }

    /** @test */
    public function reports_are_off_by_default_and_never_marked_sent_when_sending_fails(): void
    {
        $this->answer($this->question(), true, now()->subWeek());
        $this->artisan('insights:generate-weekly-reports')->assertSuccessful();
        $this->assertSame(0, StudentWeeklyReport::count());

        config(['features.report_generation.default' => true, 'features.report_delivery.default' => true]);
        $this->artisan('insights:generate-weekly-reports')->assertSuccessful();
        $this->assertSame(1, StudentWeeklyReport::count());

        // Not production and not a test chat, so the send is refused.
        $this->student->update(['telegram_chat_id' => '12345']);
        config(['services.telegram.bot_token' => '1:TEST']);
        $this->assertSame(0, app(StudentWeeklyReportDeliveryService::class)->deliverPending());
        $this->assertSame('failed', StudentWeeklyReport::first()->delivery_status);
    }

    /** @test */
    public function topics_to_revise_were_practiced_before_and_not_for_fourteen_days(): void
    {
        [$old, $recent] = Topic::factory()->count(2)->create();
        Topic::factory()->create();
        $this->answer($this->question(['topic_id' => $old->id]), false, now()->subDays(20));
        $this->answer($this->question(['topic_id' => $recent->id]), true, now()->subDays(3));

        $topics = app(StudentMistakeInsightService::class)->topicsToRevise($this->student->id);
        $this->assertSame([$old->id], $topics->pluck('topic_id')->all());
        $this->assertSame([20, null], [$topics[0]['days_since'], $topics[0]['previous_mastery']]);
    }

    /** @test */
    public function difficulty_uses_first_answers_and_needs_thirty_students(): void
    {
        $question = $this->question();
        $students = User::factory()->student()->count(30)->create();
        foreach ($students->take(29) as $i => $student) {
            $this->answer($question, $i < 11, now()->subDay(), [], $student);
        }
        $this->answer($question, true, now(), [], $students[28]); // a second try does not count
        $this->assertSame('Not enough data', app(StudentDifficultyInsightService::class)->questionDifficulty()[$question->id]['level']);

        $this->answer($question, false, now(), [], $students[29]);
        $result = app(StudentDifficultyInsightService::class)->questionDifficulty()[$question->id];
        $this->assertSame([30, 11, 'Hard'], [$result['first_attempts'], $result['correct'], $result['level']]);
    }

    /** @test */
    public function peers_need_twenty_students_with_enough_evidence(): void
    {
        $department = Department::factory()->create();
        $this->student->update(['department_id' => $department->id]);
        User::factory()->student()->count(25)->create(['department_id' => $department->id]); // no answers
        $questions = collect(range(1, 10))->map(fn () => $this->question());
        $questions->each(fn ($q) => $this->answer($q, true));

        $few = app(StudentPeerComparisonInsightService::class)->compare($this->student->id);
        $this->assertSame([false, null], [$few['available'], $few['cohort_size']]);

        User::factory()->student()->count(19)->create(['department_id' => $department->id])
            ->each(fn ($peer) => $questions->each(fn ($q, $i) => $this->answer($q, $i < 5, null, [], $peer)));
        $this->app->forgetInstance(StudentPeerComparisonInsightService::class);
        $enough = app(StudentPeerComparisonInsightService::class)->compare($this->student->id);
        $this->assertSame([true, 20, 52.5], [$enough['available'], $enough['cohort_size'], $enough['average']]);
    }

    /** @test */
    public function readiness_uses_the_active_blueprint_even_when_it_is_older(): void
    {
        $department = Department::factory()->create();
        $active = DB::table('blueprints')->insertGetId($this->required('blueprints', ['department_id' => $department->id, 'academic_year_ec' => '2016', 'is_active' => true]));
        DB::table('blueprints')->insert($this->required('blueprints', ['department_id' => $department->id, 'academic_year_ec' => '2018', 'is_active' => false]));

        $this->assertSame($active, app(StudentReadinessInsightService::class)->resolveBlueprint($department->id)->id);
    }

    /** @test */
    public function the_performance_page_loads_for_a_student_with_a_department(): void
    {
        $this->student->update(['department_id' => Department::factory()->create()->id]);
        $this->answer($this->question(), true);
        $this->actingAs($this->student, 'sanctum')->getJson('/api/v1/student/learning-insights')->assertOk();
    }

    /** @test */
    public function practice_coverage_is_limited_to_the_students_department_and_excludes_ineligible_questions(): void
    {
        $ownDepartment = Department::factory()->create();
        $otherDepartment = Department::factory()->create();
        $this->student->update(['department_id' => $ownDepartment->id]);

        $ownCourse = $this->course('Coverage own department');
        $otherCourse = $this->course('Coverage other department');
        DB::table('course_department')->insert([
            ['course_id' => $ownCourse, 'department_id' => $ownDepartment->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $otherCourse, 'department_id' => $otherDepartment->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $attemptedOwnQuestion = $this->question(['course_id' => $ownCourse]);
        $unattemptedOwnQuestion = $this->question(['course_id' => $ownCourse]);
        $otherDepartmentQuestion = $this->question(['course_id' => $otherCourse]);
        $deletedQuestion = $this->question(['course_id' => $ownCourse]);
        DB::table('questions')->where('id', $deletedQuestion->id)->update(['deleted_at' => now()]);
        $unapprovedQuestion = $this->question(['course_id' => $ownCourse, 'approved' => false]);
        $viewOnlyQuestion = $this->question(['course_id' => $ownCourse, 'question_type' => 'view_only']);

        $this->answer($attemptedOwnQuestion, true);
        $this->answer($otherDepartmentQuestion, true);
        $this->answer($deletedQuestion, true);

        $coverage = app(StudentCoverageInsightService::class)->coverageForStudent($this->student->id);

        $this->assertSame((int) $ownDepartment->id, $coverage['department_id']);
        $this->assertSame('department', $coverage['scope']);
        $this->assertSame(2, $coverage['available']);
        $this->assertSame(1, $coverage['attempted']);
        $this->assertSame(50.0, (float) $coverage['coverage']);

        $bank = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();
        $bank->assertJsonPath('data.total', $coverage['available']);
    }

    /** @test */
    public function practice_coverage_department_question_bank_keeps_primary_course_questions_with_mappings_for_another_department(): void
    {
        $ownDepartment = Department::factory()->create();
        $otherDepartment = Department::factory()->create();
        $this->student->update(['department_id' => $ownDepartment->id]);

        $ownCourse = $this->course('Question bank primary course');
        $emptyOwnCourse = $this->course('Question bank course without questions');
        $otherCourse = $this->course('Question bank mapped course');
        DB::table('course_department')->insert([
            ['course_id' => $ownCourse, 'department_id' => $ownDepartment->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $emptyOwnCourse, 'department_id' => $ownDepartment->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $otherCourse, 'department_id' => $otherDepartment->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $question = $this->question([
            'course_id' => $ownCourse,
            'difficulty' => 'easy',
            'bloom_level' => 'remember',
        ]);
        $unassignedQuestion = $this->question([
            'course_id' => $ownCourse,
            'difficulty' => null,
            'bloom_level' => null,
        ]);
        if (DB::getSchemaBuilder()->hasTable('question_curriculum_mappings')) {
            // Remove the model-created primary mapping so this fixture has only
            // an approved mapping in the other department.
            DB::table('question_curriculum_mappings')->where('question_id', $question->id)->delete();
            DB::table('question_curriculum_mappings')->insert($this->required('question_curriculum_mappings', [
                'question_id' => $question->id,
                'department_id' => $otherDepartment->id,
                'course_id' => $otherCourse,
                'status' => 'approved',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();

        $response->assertJsonPath('data.total', 2);
        $courseRows = collect($response->json('data.by_course'));
        $this->assertSame(2, (int) $courseRows->firstWhere('id', $ownCourse)['total']);
        $this->assertSame(0, (int) $courseRows->firstWhere('id', $emptyOwnCourse)['total']);
        $this->assertSame(1, (int) collect($response->json('data.by_difficulty'))->firstWhere('name', 'easy')['count']);
        $this->assertSame(1, (int) collect($response->json('data.by_difficulty'))->firstWhere('name', 'Unassigned')['count']);
        $this->assertSame(1, (int) collect($response->json('data.by_bloom_level'))->firstWhere('name', 'remember')['count']);
        $this->assertSame(1, (int) collect($response->json('data.by_bloom_level'))->firstWhere('name', 'Unassigned')['count']);
    }

    /** @test */
    public function department_question_bank_counts_primary_course_and_secondary_course_mappings_separately(): void
    {
        $department = Department::factory()->create();
        $this->student->update(['department_id' => $department->id]);

        $primaryCourse = $this->course('Primary course with legacy mapping');
        $secondaryCourse = $this->course('Secondary mapped course');
        DB::table('course_department')->insert([
            ['course_id' => $primaryCourse, 'department_id' => $department->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $secondaryCourse, 'department_id' => $department->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $question = $this->question(['course_id' => $primaryCourse]);
        if (DB::getSchemaBuilder()->hasTable('question_curriculum_mappings')) {
            // Simulate older imported data where only a secondary mapping was
            // saved, while the question's primary course remains authoritative.
            DB::table('question_curriculum_mappings')->where('question_id', $question->id)->delete();
            DB::table('question_curriculum_mappings')->insert($this->required('question_curriculum_mappings', [
                'question_id' => $question->id,
                'department_id' => $department->id,
                'course_id' => $secondaryCourse,
                'status' => 'approved',
                'role' => 'secondary',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();

        $response->assertJsonPath('data.total', 1);
        $courseRows = collect($response->json('data.by_course'));
        $this->assertSame(1, (int) $courseRows->firstWhere('id', $primaryCourse)['total']);
        $this->assertSame(1, (int) $courseRows->firstWhere('id', $secondaryCourse)['total']);
    }

    /** @test */
    public function practice_coverage_does_not_fall_back_to_the_global_bank_without_a_student_department(): void
    {
        $this->student->update(['department_id' => null]);
        $coverage = app(StudentCoverageInsightService::class)->coverageForStudent($this->student->id);

        $this->assertNull($coverage['attempted']);
        $this->assertNull($coverage['available']);
        $this->assertNull($coverage['coverage']);
        $this->assertNull($coverage['department_id']);
        $this->assertSame('department_unavailable', $coverage['status']);
        $this->assertNotEmpty($coverage['reason']);
    }


    /** @test */
    public function performance_overview_uses_graded_answers_and_reports_skips_separately(): void
    {
        $courseId = $this->course('Graded answer consistency');
        $correctQuestion = $this->question(['course_id' => $courseId]);
        $incorrectQuestion = $this->question(['course_id' => $courseId]);
        $ungradedQuestion = $this->question(['course_id' => $courseId]);

        $this->answer($correctQuestion, true);
        $this->answer($incorrectQuestion, false);
        $this->answer($ungradedQuestion, null);

        $attempts = DB::table('exam_attempts')
            ->where('user_id', $this->student->id)
            ->orderBy('id')
            ->get();
        $attemptTotals = [
            ['total_questions' => 1, 'correct_answers' => 1, 'wrong_answers' => 0, 'skipped_answers' => 0],
            ['total_questions' => 1, 'correct_answers' => 0, 'wrong_answers' => 1, 'skipped_answers' => 0],
            ['total_questions' => 1, 'correct_answers' => 0, 'wrong_answers' => 0, 'skipped_answers' => 1],
        ];
        foreach ($attempts as $index => $attempt) {
            DB::table('exam_attempts')->where('id', $attempt->id)->update($attemptTotals[$index]);
        }

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/overview')
            ->assertOk();

        $response->assertJsonPath('data.overview.total_questions_attempted', 2);
        $response->assertJsonPath('data.overview.total_correct', 1);
        $response->assertJsonPath('data.overview.total_incorrect', 1);
        $response->assertJsonPath('data.overview.total_skipped', 1);
        $this->assertEquals(50.0, (float) $response->json('data.overview.overall_accuracy'));
        $response->assertJsonPath('data.by_course.' . $courseId . '.total', 2);
        $this->assertEquals(50.0, (float) $response->json('data.by_course.' . $courseId . '.accuracy'));
    }

    /** @test */
    public function performance_overview_does_not_overwrite_courses_with_the_same_name(): void
    {
        $firstCourse = $this->course('Shared course name');
        $secondCourse = $this->course('Shared course name');
        $this->answer($this->question(['course_id' => $firstCourse]), true);
        $this->answer($this->question(['course_id' => $secondCourse]), false);

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/overview')
            ->assertOk();

        $byCourse = $response->json('data.by_course');
        $this->assertArrayHasKey((string) $firstCourse, $byCourse);
        $this->assertArrayHasKey((string) $secondCourse, $byCourse);
        $this->assertCount(2, $byCourse);
    }


    /** @test */
    public function course_mastery_coverage_and_inventory_include_department_specific_secondary_mappings(): void
    {
        $primaryDepartment = Department::factory()->create();
        $studentDepartment = Department::factory()->create();
        $this->student->update(['department_id' => $studentDepartment->id]);
        $primaryCourse = $this->course('Primary curriculum course');
        $secondaryCourse = $this->course('Secondary curriculum course');
        $thirdCourse = $this->course('Another secondary curriculum course');

        DB::table('course_department')->insert([
            ['course_id' => $primaryCourse, 'department_id' => $primaryDepartment->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $secondaryCourse, 'department_id' => $studentDepartment->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $thirdCourse, 'department_id' => $studentDepartment->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $primaryChapterId = DB::table('chapters')->insertGetId($this->required('chapters', [
            'course_id' => $primaryCourse,
            'name' => 'Primary course chapter',
        ]));
        $primaryTopicId = DB::table('topics')->insertGetId($this->required('topics', [
            'chapter_id' => $primaryChapterId,
            'topic_name' => 'Primary course topic',
        ]));
        $chapterId = DB::table('chapters')->insertGetId($this->required('chapters', [
            'course_id' => $secondaryCourse,
            'name' => 'Secondary course chapter',
        ]));
        $topicId = DB::table('topics')->insertGetId($this->required('topics', [
            'chapter_id' => $chapterId,
            'topic_name' => 'Secondary course topic',
        ]));

        $question = $this->question([
            'course_id' => $primaryCourse,
            'chapter_id' => $primaryChapterId,
            'topic_id' => $primaryTopicId,
        ]);
        $departmentExam = Exam::factory()->create([
            'department_id' => $studentDepartment->id,
            'is_active' => true,
        ]);
        DB::table('exam_questions')->insert($this->required('exam_questions', [
            'exam_id' => $departmentExam->id,
            'question_id' => $question->id,
        ]));

        app(QuestionMappingService::class)->add($question, [
            'department_id' => $studentDepartment->id,
            'course_id' => $secondaryCourse,
            'chapter_id' => $chapterId,
            'topic_id' => $topicId,
        ], $this->student->id);

        $thirdChapterId = DB::table('chapters')->insertGetId($this->required('chapters', [
            'course_id' => $thirdCourse,
            'name' => 'Third course chapter',
        ]));
        $thirdTopicId = DB::table('topics')->insertGetId($this->required('topics', [
            'chapter_id' => $thirdChapterId,
            'topic_name' => 'Third course topic',
        ]));
        app(QuestionMappingService::class)->add($question, [
            'department_id' => $studentDepartment->id,
            'course_id' => $thirdCourse,
            'chapter_id' => $thirdChapterId,
            'topic_id' => $thirdTopicId,
        ], $this->student->id);

        $this->answer($question, true);

        $mastery = app(StudentMasteryInsightService::class)->studentMastery(
            $this->student->id,
            $secondaryCourse,
            null,
            null,
            null,
            (int) $studentDepartment->id
        );
        $coverage = app(StudentCoverageInsightService::class)->coverageForStudent(
            $this->student->id,
            $secondaryCourse
        );
        $thirdCoverage = app(StudentCoverageInsightService::class)->coverageForStudent(
            $this->student->id,
            $thirdCourse
        );
        $inventory = app(StudentCoverageInsightService::class)->courseInventory(
            $secondaryCourse,
            (int) $studentDepartment->id
        );

        $this->assertSame(1, $mastery['answered']);
        $this->assertSame(1, $coverage['available']);
        $this->assertSame(1, $coverage['attempted']);
        $this->assertSame(100.0, (float) $coverage['coverage']);
        $this->assertSame(1, $thirdCoverage['available']);
        $this->assertSame(1, $thirdCoverage['attempted']);
        $this->assertSame(100.0, (float) $thirdCoverage['coverage']);
        $this->assertCount(1, $inventory);
        $this->assertSame(1, $inventory[0]['published']);

        $bank = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();
        $bank->assertJsonPath('data.total', 1);
        $secondaryCourseRow = collect($bank->json('data.by_course'))
            ->firstWhere('id', (int) $secondaryCourse);
        $this->assertNotNull($secondaryCourseRow);
        $this->assertSame($topicId, $secondaryCourseRow['chapters'][0]['topics'][0]['id']);
        $this->assertSame(1, $secondaryCourseRow['chapters'][0]['topics'][0]['count']);

        $performance = $this->getJson('/api/v1/student/performance/overview')->assertOk();
        $performance->assertJsonPath('data.by_course.' . $secondaryCourse . '.course_id', $secondaryCourse);
        $performance->assertJsonPath('data.by_course.' . $thirdCourse . '.course_id', $thirdCourse);
        $performanceTopics = collect($performance->json('data.by_topic'));
        $this->assertTrue($performanceTopics->contains(fn ($row) => (int) $row['course_id'] === $secondaryCourse && (int) $row['topic_id'] === $topicId));
        $this->assertTrue($performanceTopics->contains(fn ($row) => (int) $row['course_id'] === $thirdCourse && (int) $row['topic_id'] === $thirdTopicId));
    }


    /** @test */
    public function blueprint_question_coverage_is_weighted_by_question_inventory_not_equal_course_percentages(): void
    {
        $department = Department::factory()->create();
        $courseA = $this->course('Small coverage course');
        $courseB = $this->course('Large coverage course');
        DB::table('course_department')->insert([
            ['course_id' => $courseA, 'department_id' => $department->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $courseB, 'department_id' => $department->id, 'created_at' => now(), 'updated_at' => now()],
        ]);
        $this->student->update(['department_id' => $department->id]);

        $blueprintId = DB::table('blueprints')->insertGetId($this->required('blueprints', [
            'department_id' => $department->id,
            'academic_year_ec' => '2026',
            'is_active' => true,
        ]));
        $themeId = DB::table('blueprint_themes')->insertGetId($this->required('blueprint_themes', [
            'blueprint_id' => $blueprintId,
            'name' => 'Coverage weighting',
            'theme_share_percentage' => 100,
        ]));
        DB::table('blueprint_courses')->insert([
            $this->required('blueprint_courses', [
                'blueprint_theme_id' => $themeId,
                'course_id' => $courseA,
                'weight_percentage' => 50,
            ]),
            $this->required('blueprint_courses', [
                'blueprint_theme_id' => $themeId,
                'course_id' => $courseB,
                'weight_percentage' => 50,
            ]),
        ]);

        $attemptedQuestion = $this->question(['course_id' => $courseA]);
        $this->answer($attemptedQuestion, true);

        $creator = User::factory()->admin()->create();
        $questionRow = $this->required('questions', [
            'course_id' => $courseB,
            'question_text' => 'Large course eligible question 1',
            'question_type' => 'mcq',
            'created_by' => $creator->id,
            'approved' => true,
            'points' => 1,
        ]);
        for ($i = 1; $i <= 100; $i++) {
            $questionRow['question_text'] = 'Large course eligible question ' . $i;
            DB::table('questions')->insert($questionRow);
        }

        $readiness = app(StudentReadinessInsightService::class)
            ->readinessForStudent($this->student->id);

        $this->assertSame(0.99, (float) $readiness['coverage']);
    }


    /** @test */
    public function performance_overview_excludes_deleted_unapproved_and_view_only_questions(): void
    {
        $courseId = $this->course('Only eligible questions count');
        $deleted = $this->question(['course_id' => $courseId]);
        $unapproved = $this->question(['course_id' => $courseId, 'approved' => false]);
        $viewOnly = $this->question(['course_id' => $courseId, 'question_type' => 'view_only']);

        $this->answer($deleted, true);
        $this->answer($unapproved, true);
        $this->answer($viewOnly, true);
        DB::table('questions')->where('id', $deleted->id)->update(['deleted_at' => now()]);

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/overview')
            ->assertOk();

        $response->assertJsonPath('data.overview.total_questions_attempted', 0);
        $response->assertJsonPath('data.overview.total_correct', 0);
        $response->assertJsonPath('data.overview.total_incorrect', 0);
        $this->assertSame([], $response->json('data.by_course'));
        $this->assertSame([], $response->json('data.by_topic'));
    }


    /** @test */
    public function department_question_hierarchy_counts_a_question_once_at_each_level_with_multiple_topic_mappings(): void
    {
        $department = Department::factory()->create();
        $this->student->update(['department_id' => $department->id]);
        $courseId = $this->course('Multiple topic mapping course');
        DB::table('course_department')->insert([
            'course_id' => $courseId,
            'department_id' => $department->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $chapterId = DB::table('chapters')->insertGetId($this->required('chapters', [
            'course_id' => $courseId,
            'name' => 'Shared chapter',
        ]));
        $primaryTopicId = DB::table('topics')->insertGetId($this->required('topics', [
            'chapter_id' => $chapterId,
            'topic_name' => 'Primary topic',
        ]));
        $secondaryTopicId = DB::table('topics')->insertGetId($this->required('topics', [
            'chapter_id' => $chapterId,
            'topic_name' => 'Secondary topic',
        ]));

        $question = $this->question([
            'course_id' => $courseId,
            'chapter_id' => $chapterId,
            'topic_id' => $primaryTopicId,
        ]);
        app(QuestionMappingService::class)->add($question, [
            'department_id' => $department->id,
            'course_id' => $courseId,
            'chapter_id' => $chapterId,
            'topic_id' => $secondaryTopicId,
        ], $this->student->id);
        $mappedTopicIds = DB::table('question_curriculum_mappings')
            ->where('question_id', $question->id)
            ->where('status', 'approved')
            ->pluck('topic_id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();
        $this->assertSame([$primaryTopicId, $secondaryTopicId], $mappedTopicIds);
        $this->answer($question, true);

        $bank = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/question-bank')
            ->assertOk();

        $bank->assertJsonPath('data.total', 1);
        $courseRow = collect($bank->json('data.by_course'))->firstWhere('id', (int) $courseId);
        $this->assertNotNull($courseRow);
        $this->assertSame(1, $courseRow['total']);
        $this->assertSame(1, $courseRow['chapters'][0]['count']);
        $this->assertCount(2, $courseRow['chapters'][0]['topics']);
        $this->assertSame(
            [1, 1],
            collect($courseRow['chapters'][0]['topics'])->pluck('count')->sort()->values()->all()
        );

        $performance = $this->getJson('/api/v1/student/performance/overview')->assertOk();
        $performance->assertJsonPath('data.by_course.' . $courseId . '.total', 1);
        $this->assertCount(2, $performance->json('data.by_topic'));
        $this->assertSame(
            [1, 1],
            collect($performance->json('data.by_topic'))->pluck('total')->sort()->values()->all()
        );
    }

    /** @test */
    public function trends_and_monthly_attempts_use_valid_answers_and_department_scope(): void
    {
        $ownDepartment = Department::factory()->create();
        $otherDepartment = Department::factory()->create();
        $this->student->update(['department_id' => $ownDepartment->id]);

        $ownCourse = $this->course('Trends own course');
        $otherCourse = $this->course('Trends other course');
        DB::table('course_department')->insert([
            ['course_id' => $ownCourse, 'department_id' => $ownDepartment->id, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => $otherCourse, 'department_id' => $otherDepartment->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $qOwnA = $this->question(['course_id' => $ownCourse]);
        $qOwnB = $this->question(['course_id' => $ownCourse]);
        $qOther = $this->question(['course_id' => $otherCourse]);
        $qUnapproved = $this->question(['course_id' => $ownCourse, 'approved' => false]);
        $qViewOnly = $this->question(['course_id' => $ownCourse, 'question_type' => 'view_only']);

        $examId = Exam::factory()->create(['department_id' => $ownDepartment->id])->id;

        $makeAttempt = function (Carbon $when, string $status = 'completed') use ($examId) {
            return ExamAttempt::factory()->create([
                'user_id' => $this->student->id,
                'exam_id' => $examId,
                'status' => $status,
                'start_time' => $when->copy()->subMinutes(30),
                'end_time' => $when,
                'completed_at' => $when,
                'total_questions' => 99,
                'correct_answers' => 99,
                'wrong_answers' => 0,
                'skipped_answers' => 0,
                'score' => 75,
                'passed' => true,
                'pass_mark' => 50,
            ]);
        };
        $addAnswer = function (ExamAttempt $attempt, Question $question, ?bool $correct, bool $answered = true) {
            DB::table('student_answers')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option_id' => $answered ? $question->options()->value('id') : null,
                'is_correct' => $correct,
                'answered_at' => $attempt->completed_at,
            ]);
        };

        $lastMonth = now()->copy()->subMonthNoOverflow()->startOfDay();
        $thisMonth = now()->copy()->startOfDay();

        $lastAttempt = $makeAttempt($lastMonth);
        $addAnswer($lastAttempt, $qOwnA, true);
        $addAnswer($lastAttempt, $qOther, true);
        $addAnswer($lastAttempt, $qUnapproved, true);
        $addAnswer($lastAttempt, $qOwnB, false, false); // skipped

        $thisAttempt = $makeAttempt($thisMonth);
        $addAnswer($thisAttempt, $qOwnA, false);
        $addAnswer($thisAttempt, $qOwnB, true);
        $addAnswer($thisAttempt, $qViewOnly, true);
        $addAnswer($thisAttempt, $qOther, false);

        $activeAttempt = $makeAttempt($thisMonth, 'in_progress');
        $addAnswer($activeAttempt, $qOwnB, true);

        $trendsResponse = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/trends')
            ->assertOk();

        $trends = collect($trendsResponse->json('data.trends'))->keyBy('month');
        $lastRow = $trends->get($lastMonth->format('Y-m'));
        $thisRow = $trends->get($thisMonth->format('Y-m'));
        $this->assertNotNull($lastRow);
        $this->assertNotNull($thisRow);
        $this->assertSame([1, 1, 1], [(int) $lastRow['total_attempts'], (int) $lastRow['total_questions'], (int) $lastRow['total_correct']]);
        $this->assertSame([1, 2, 1], [(int) $thisRow['total_attempts'], (int) $thisRow['total_questions'], (int) $thisRow['total_correct']]);
        $this->assertEquals(100.0, (float) $lastRow['accuracy']);
        $this->assertEquals(50.0, (float) $thisRow['accuracy']);

        $subjects = $trendsResponse->json('data.subject_trends');
        $this->assertArrayHasKey('Trends own course', $subjects);
        $this->assertArrayNotHasKey('Trends other course', $subjects);
        $this->assertSame([3, 2], [(int) $subjects['Trends own course']['total'], (int) $subjects['Trends own course']['correct']]);

        $monthResponse = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/attempts-by-month?month=' . $thisMonth->format('Y-m'))
            ->assertOk()
            ->assertJsonPath('data.total_attempts', 1);

        $attemptRow = collect($monthResponse->json('data.attempts'))->firstWhere('attempt_id', $thisAttempt->id);
        $this->assertNotNull($attemptRow);
        $this->assertSame([1, 2], [(int) $attemptRow['correct'], (int) $attemptRow['total']]);
        $this->assertTrue((bool) $attemptRow['passed']);
    }

    /** @test */
    public function retried_questions_count_once_in_overview_but_each_attempt_keeps_its_activity_total(): void
    {
        $retried = $this->question();
        $once = $this->question();
        $missed = $this->question();

        $this->answer($retried, false, now()->subDays(2));
        $this->answer($retried, true, now()->subDay());
        $this->answer($once, true, now()->subDay());
        $this->answer($missed, false, now()->subDay());

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/performance/overview')
            ->assertOk();

        // The retried question uses its latest answer only.
        $response->assertJsonPath('data.overview.total_questions_attempted', 3);
        $response->assertJsonPath('data.overview.total_correct', 2);
        $response->assertJsonPath('data.overview.total_incorrect', 1);
        $this->assertEquals(66.7, (float) $response->json('data.overview.overall_accuracy'));

        // Every completed attempt still counts its own answers in activity.
        $response->assertJsonPath('data.overview.total_attempts', 4);
        $activity = collect($response->json('data.recent_activity'));
        $this->assertCount(4, $activity);
        $this->assertSame([1, 1, 1, 1], $activity->pluck('total')->sort()->values()->all());
        $this->assertSame(2, $activity->where('correct', 1)->count());
        $this->assertSame(2, $activity->where('correct', 0)->count());
    }

}
