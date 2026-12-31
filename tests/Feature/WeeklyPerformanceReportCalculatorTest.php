<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\User;
use App\Services\Performance\WeeklyPerformanceReportCalculator;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WeeklyPerformanceReportCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_counts_displayed_questions_including_unanswered_and_excludes_retakes(): void
    {
        $student = User::factory()->create();
        $category = ExamCategory::firstOrCreate(
            ['slug' => 'weekly-report-test'],
            ['name' => 'Weekly Report Test', 'is_real_exam' => true]
        );
        $exam = Exam::create([
            'exam_title' => 'Weekly Report Exam',
            'category_id' => $category->id,
            'created_by' => $student->id,
            'total_time' => 60,
            'is_active' => true,
        ]);

        $questions = Question::factory()->count(3)->create();
        $first = ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'status' => 'completed',
            'total_questions' => 2,
            'correct_answers' => 1,
            'wrong_answers' => 0,
            'skipped_answers' => 1,
            'start_time' => now()->subDays(3),
            'end_time' => now()->subDays(3)->addHour(),
            'completed_at' => now()->subDays(3)->addHour(),
        ]);

        DB::table('exam_attempt_question_snapshots')->insert([
            [
                'attempt_id' => $first->id,
                'question_id' => $questions[0]->id,
                'question_order' => 1,
                'points' => 1,
                'shown_at' => now()->subDays(3)->addMinutes(1),
                'time_spent_seconds' => 12,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'attempt_id' => $first->id,
                'question_id' => $questions[1]->id,
                'question_order' => 2,
                'points' => 1,
                'shown_at' => now()->subDays(3)->addMinutes(2),
                'time_spent_seconds' => 18,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('student_answers')->insert([
            'attempt_id' => $first->id,
            'question_id' => $questions[0]->id,
            'answer_text' => 'answer',
            'is_correct' => true,
            'answered_at' => now()->subDays(3)->addMinutes(3),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $retake = ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'status' => 'completed',
            'total_questions' => 1,
            'correct_answers' => 0,
            'wrong_answers' => 1,
            'skipped_answers' => 0,
            'start_time' => now()->subDays(2),
            'end_time' => now()->subDays(2)->addHour(),
            'completed_at' => now()->subDays(2)->addHour(),
        ]);
        DB::table('exam_attempt_question_snapshots')->insert([
            'attempt_id' => $retake->id,
            'question_id' => $questions[2]->id,
            'question_order' => 1,
            'points' => 1,
            'shown_at' => now()->subDays(2)->addMinutes(1),
            'time_spent_seconds' => 45,
            'snapshot_source' => 'at_attempt_start',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $report = app(WeeklyPerformanceReportCalculator::class)->calculate(
            $student->id,
            Carbon::now('Africa/Addis_Ababa')->startOfWeek(Carbon::MONDAY),
            Carbon::now('Africa/Addis_Ababa')->endOfWeek(Carbon::SUNDAY)
        );

        $this->assertSame(1, $report['summary']['exams_attempted']);
        $this->assertSame(1, $report['summary']['retakes_excluded']);
        $this->assertSame(2, $report['summary']['questions_shown']);
        $this->assertSame(1, $report['summary']['answered']);
        $this->assertSame(1, $report['summary']['correct']);
        $this->assertSame(0, $report['summary']['incorrect']);
        $this->assertSame(1, $report['summary']['unanswered']);
        $this->assertSame(50.0, $report['summary']['score']);
        $this->assertSame(30, $report['summary']['active_seconds']);
        $this->assertCount(2, $report['question_appendix']);
        $this->assertFalse($report['percentiles']['weekly_weighted']['system']['available']);
    }


    public function test_no_activity_returns_a_new_empty_report_payload(): void
    {
        $student = User::factory()->create();

        $report = app(WeeklyPerformanceReportCalculator::class)->calculate(
            $student->id,
            Carbon::now('Africa/Addis_Ababa')->startOfWeek(Carbon::MONDAY),
            Carbon::now('Africa/Addis_Ababa')->endOfWeek(Carbon::SUNDAY)
        );

        $this->assertSame(0, $report['summary']['exams_attempted']);
        $this->assertSame(0, $report['summary']['questions_shown']);
        $this->assertNull($report['summary']['score']);
        $this->assertSame('New', $report['summary']['change']['label']);
        $this->assertSame([], $report['question_appendix']);
    }

    public function test_system_percentile_is_available_with_exactly_ten_other_first_attempt_students(): void
    {
        $student = User::factory()->create();
        $category = ExamCategory::firstOrCreate(
            ['slug' => 'weekly-percentile-test'],
            ['name' => 'Weekly Percentile Test', 'is_real_exam' => true]
        );
        $exam = Exam::create([
            'exam_title' => 'Percentile Test Exam',
            'category_id' => $category->id,
            'created_by' => $student->id,
            'total_time' => 60,
            'is_active' => true,
        ]);

        ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'status' => 'completed',
            'total_questions' => 10,
            'correct_answers' => 5,
            'wrong_answers' => 5,
            'skipped_answers' => 0,
            'start_time' => now()->subDays(3),
            'end_time' => now()->subDays(3)->addHour(),
            'completed_at' => now()->subDays(3)->addHour(),
        ]);

        for ($index = 0; $index < 10; $index++) {
            $peer = User::factory()->create();
            ExamAttempt::create([
                'user_id' => $peer->id,
                'exam_id' => $exam->id,
                'status' => 'completed',
                'total_questions' => 10,
                'correct_answers' => 4,
                'wrong_answers' => 6,
                'skipped_answers' => 0,
                'start_time' => now()->subDays(3),
                'end_time' => now()->subDays(3)->addHour(),
                'completed_at' => now()->subDays(3)->addHour(),
            ]);
        }

        $report = app(WeeklyPerformanceReportCalculator::class)->calculate(
            $student->id,
            Carbon::now('Africa/Addis_Ababa')->startOfWeek(Carbon::MONDAY),
            Carbon::now('Africa/Addis_Ababa')->endOfWeek(Carbon::SUNDAY)
        );

        $percentile = $report['percentiles']['by_exam'][$exam->id]['system'];
        $this->assertTrue($percentile['available']);
        $this->assertSame(10, $percentile['other_students']);
        $this->assertSame(100.0, $percentile['percentile']);
    }

    public function test_does_not_count_unseen_questions_from_a_frozen_question_set(): void
    {
        $student = User::factory()->create();
        $category = ExamCategory::firstOrCreate(
            ['slug' => 'weekly-exposure-test'],
            ['name' => 'Weekly Exposure Test', 'is_real_exam' => true]
        );
        $exam = Exam::create([
            'exam_title' => 'Exposure Test Exam',
            'category_id' => $category->id,
            'created_by' => $student->id,
            'total_time' => 60,
            'is_active' => true,
        ]);
        $questions = Question::factory()->count(2)->create();
        $attempt = ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'status' => 'completed',
            'total_questions' => 2,
            'correct_answers' => 1,
            'wrong_answers' => 0,
            'skipped_answers' => 1,
            'start_time' => now()->subDays(3),
            'end_time' => now()->subDays(3)->addHour(),
            'completed_at' => now()->subDays(3)->addHour(),
        ]);

        DB::table('exam_attempt_question_snapshots')->insert([
            [
                'attempt_id' => $attempt->id,
                'question_id' => $questions[0]->id,
                'question_order' => 1,
                'points' => 1,
                'shown_at' => now()->subDays(3)->addMinutes(1),
                'time_spent_seconds' => 10,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'attempt_id' => $attempt->id,
                'question_id' => $questions[1]->id,
                'question_order' => 2,
                'points' => 1,
                'shown_at' => null,
                'time_spent_seconds' => 0,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        DB::table('student_answers')->insert([
            'attempt_id' => $attempt->id,
            'question_id' => $questions[0]->id,
            'answer_text' => 'answer',
            'is_correct' => true,
            'answered_at' => now()->subDays(3)->addMinutes(2),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $report = app(WeeklyPerformanceReportCalculator::class)->calculate(
            $student->id,
            Carbon::now('Africa/Addis_Ababa')->subDays(6)->startOfWeek(Carbon::MONDAY),
            Carbon::now('Africa/Addis_Ababa')->subDays(6)->endOfWeek(Carbon::SUNDAY)
        );

        $this->assertSame(1, $report['summary']['questions_shown']);
        $this->assertSame(1, $report['summary']['answered']);
        $this->assertSame(0, $report['summary']['unanswered']);
        $this->assertCount(1, $report['question_appendix']);
    }
}
