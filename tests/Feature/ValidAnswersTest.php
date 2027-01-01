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
use App\Services\StudentDifficultyInsightService;
use App\Services\StudentMasteryInsightService;
use App\Services\StudentMistakeInsightService;
use App\Services\StudentPeerComparisonInsightService;
use App\Services\StudentReadinessInsightService;
use App\Services\StudentCoverageInsightService;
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
    public function practice_coverage_uses_the_same_distinct_department_question_population_for_both_counts(): void
    {
        $department = Department::factory()->create();
        $otherDepartment = Department::factory()->create();
        $courseA = $this->course('Coverage department course A');
        $courseB = $this->course('Coverage other department course');
        $courseC = $this->course('Coverage department course C');
        $department->courses()->attach([$courseA, $courseC]);
        $otherDepartment->courses()->attach($courseB);
        $this->student->update(['department_id' => $department->id]);

        $questionA = $this->question(['course_id' => $courseA]);
        $questionB = $this->question(['course_id' => $courseB]);
        $questionC = $this->question(['course_id' => $courseC]);
        $deletedQuestion = $this->question(['course_id' => $courseA]);

        if (DB::getSchemaBuilder()->hasTable('question_curriculum_mappings')) {
            DB::table('question_curriculum_mappings')->insert([
                'question_id' => $questionA->id,
                'department_id' => $department->id,
                'course_id' => $courseC,
                'chapter_id' => null,
                'topic_id' => null,
                'sub_topic_id' => null,
                'location_key' => 'c' . $courseC . ':ch0:t0:s0',
                'role' => 'secondary',
                'status' => 'approved',
                'source' => 'manual',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('questions')->where('id', $deletedQuestion->id)->update(['deleted_at' => now()]);

        $this->answer($questionA, true);
        $this->answer($questionA, false);
        $this->answer($questionB, true);
        $this->answer($questionC, true);
        $this->answer($deletedQuestion, true);

        $coverage = app(StudentCoverageInsightService::class)->coverageForStudent($this->student->id);

        $this->assertSame('available', $coverage['status']);
        $this->assertSame((int) $department->id, $coverage['department_id']);
        $this->assertSame(2, $coverage['available']);
        $this->assertSame(2, $coverage['attempted']);
        $this->assertSame(100.0, (float) $coverage['coverage']);
    }

    /** @test */
    public function practice_coverage_never_falls_back_to_a_global_count_without_a_student_department(): void
    {
        $this->student->update(['department_id' => null]);
        $this->question();

        $coverage = app(StudentCoverageInsightService::class)->coverageForStudent($this->student->id);

        $this->assertSame('department_unavailable', $coverage['status']);
        $this->assertNull($coverage['coverage']);
        $this->assertNull($coverage['available']);
    }


    /** @test */
    public function course_mastery_includes_questions_with_an_approved_secondary_curriculum_mapping(): void
    {
        $department = Department::factory()->create();
        $primaryCourse = $this->course('Primary mapped course');
        $secondaryCourse = $this->course('Secondary mapped course');
        $department->courses()->attach([$primaryCourse, $secondaryCourse]);

        foreach (range(1, 10) as $index) {
            $question = $this->question(['course_id' => $primaryCourse]);
            DB::table('question_curriculum_mappings')->insert([
                'question_id' => $question->id,
                'department_id' => $department->id,
                'course_id' => $secondaryCourse,
                'chapter_id' => null,
                'topic_id' => null,
                'sub_topic_id' => null,
                'location_key' => 'c' . $secondaryCourse . ':ch0:t0:s0',
                'role' => 'secondary',
                'status' => 'approved',
                'source' => 'manual',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->answer($question, true);
        }

        $mastery = app(StudentMasteryInsightService::class)
            ->studentMastery($this->student->id, $secondaryCourse);

        $this->assertSame(10, $mastery['answered']);
        $this->assertSame(10, $mastery['correct']);
        $this->assertSame(100.0, (float) $mastery['mastery']);
    }


    /** @test */
    public function blueprint_question_coverage_is_weighted_by_question_inventory_not_equal_course_percentages(): void
    {
        $department = Department::factory()->create();
        $courseA = $this->course('Small coverage course');
        $courseB = $this->course('Large coverage course');
        $department->courses()->attach([$courseA, $courseB]);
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

        // 1 attempted out of 101 eligible questions = 0.99%, not the
        // unweighted mean of 100% for one question and 0% for 100 questions.
        $this->assertSame(0.99, (float) $readiness['coverage']);
    }

}
