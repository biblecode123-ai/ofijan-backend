<?php

namespace Tests\Feature;

use App\Models\RecommendationRule;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\StudentRecommendation;
use App\Models\StudentWeeklyReport;
use App\Models\User;
use App\Services\Performance\WeeklyRecommendationEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeeklyRecommendationEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_rule_threshold_and_minimum_question_count_are_enforced_and_runs_are_idempotent(): void
    {
        $student = User::factory()->create();
        $report = StudentWeeklyReport::create([
            'student_id' => $student->id,
            'period_start' => now()->subWeek()->startOfWeek()->toDateString(),
            'period_end' => now()->subWeek()->endOfWeek()->toDateString(),
            'payload' => [
                'performance_report' => [
                    'summary' => ['questions_shown' => 20, 'correct' => 8, 'score' => 40],
                    'breakdown' => [
                        'chapter' => [
                            ['id' => 101, 'label' => 'Too little evidence', 'total' => 4, 'correct' => 1, 'incorrect' => 3, 'unanswered' => 0, 'score' => 25],
                            ['id' => 102, 'label' => 'Weak chapter', 'total' => 10, 'correct' => 4, 'incorrect' => 4, 'unanswered' => 2, 'score' => 40],
                            ['id' => 103, 'label' => 'Threshold edge', 'total' => 10, 'correct' => 5, 'incorrect' => 5, 'unanswered' => 0, 'score' => 50],
                        ],
                    ],
                ],
            ],
            'generated_at' => now(),
        ]);

        RecommendationRule::create([
            'name' => 'Weak chapter practice',
            'metric' => 'chapter_accuracy',
            'operator' => '<',
            'threshold' => 50,
            'minimum_questions' => 5,
            'message_templates' => ['en' => 'Practice this chapter again.'],
            'action_type' => 'practice_set',
            'priority' => 10,
            'active' => true,
        ]);

        $engine = app(WeeklyRecommendationEngine::class);
        $this->assertSame(1, $engine->evaluate($report));
        $this->assertSame(0, $engine->evaluate($report));

        $recommendations = StudentRecommendation::where('weekly_report_id', $report->id)->get();
        $this->assertCount(1, $recommendations);
        $this->assertSame(102, (int) $recommendations->first()->area_id);
        $this->assertSame(10, (int) data_get($recommendations->first()->numbers_used, 'questions'));
        $this->assertFalse((bool) data_get($recommendations->first()->numbers_used, 'action.available'));

        $nextReport = StudentWeeklyReport::create([
            'student_id' => $student->id,
            'period_start' => now()->startOfWeek()->toDateString(),
            'period_end' => now()->endOfWeek()->toDateString(),
            'payload' => [
                'performance_report' => [
                    'summary' => ['questions_shown' => 10, 'correct' => 7, 'score' => 70],
                    'breakdown' => [
                        'chapter' => [
                            ['id' => 102, 'label' => 'Weak chapter', 'total' => 10, 'correct' => 7, 'incorrect' => 2, 'unanswered' => 1, 'score' => 70],
                        ],
                    ],
                ],
            ],
            'generated_at' => now(),
        ]);
        $engine->evaluate($nextReport);
        $this->assertSame(70.0, (float) $recommendations->first()->fresh()->score_after);
    }

    public function test_more_specific_topic_recommendation_replaces_overlapping_chapter_recommendation(): void
    {
        $student = User::factory()->create();
        $course = Course::create(['code' => 'WEEKLY-'.uniqid(), 'name' => 'Weekly Recommendation Course', 'is_active' => true]);
        $chapter = Chapter::create(['course_id' => $course->id, 'name' => 'Parent chapter', 'is_active' => true]);
        $topic = Topic::create(['chapter_id' => $chapter->id, 'topic_name' => 'Specific topic', 'is_active' => true]);

        $report = StudentWeeklyReport::create([
            'student_id' => $student->id,
            'period_start' => now()->subWeek()->startOfWeek()->toDateString(),
            'period_end' => now()->subWeek()->endOfWeek()->toDateString(),
            'payload' => [
                'performance_report' => [
                    'summary' => ['questions_shown' => 20, 'correct' => 8, 'score' => 40],
                    'breakdown' => [
                        'chapter' => [
                            ['id' => $chapter->id, 'label' => 'Parent chapter', 'total' => 10, 'correct' => 4, 'incorrect' => 4, 'unanswered' => 2, 'score' => 40],
                        ],
                        'topic' => [
                            ['id' => $topic->id, 'label' => 'Specific topic', 'total' => 8, 'correct' => 2, 'incorrect' => 4, 'unanswered' => 2, 'score' => 25],
                        ],
                    ],
                ],
            ],
            'generated_at' => now(),
        ]);

        RecommendationRule::create([
            'name' => 'Chapter practice',
            'metric' => 'chapter_accuracy',
            'operator' => '<',
            'threshold' => 50,
            'minimum_questions' => 5,
            'message_templates' => ['en' => 'Review this chapter.'],
            'action_type' => 'practice_set',
            'priority' => 1,
            'active' => true,
        ]);
        RecommendationRule::create([
            'name' => 'Topic practice',
            'metric' => 'topic_accuracy',
            'operator' => '<',
            'threshold' => 50,
            'minimum_questions' => 5,
            'message_templates' => ['en' => 'Review this topic.'],
            'action_type' => 'practice_set',
            'priority' => 10,
            'active' => true,
        ]);

        app(WeeklyRecommendationEngine::class)->evaluate($report);

        $recommendations = StudentRecommendation::where('weekly_report_id', $report->id)->get();
        $this->assertCount(1, $recommendations);
        $this->assertSame('topic', $recommendations->first()->area_type);
        $this->assertSame($topic->id, (int) $recommendations->first()->area_id);
    }
}
