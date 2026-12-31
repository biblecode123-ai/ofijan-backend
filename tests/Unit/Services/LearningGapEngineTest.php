<?php

namespace Tests\\Unit\\Services;

use App\\Services\\LearningGapEngine;
use Illuminate\\Support\\Collection;
use Tests\\TestCase;

class LearningGapEngineTest extends TestCase
{
    public function test_retries_do_not_count_as_new_questions_for_gap_detection(): void
    {
        $events = collect();
        for ($i = 1; $i <= 4; $i++) {
            $events->push($this->event($i, $i, false, '2026-01-0'.$i));
            $events->push($this->event($i + 10, $i, false, '2026-01-1'.$i));
        }

        $result = app(LearningGapEngine::class)->build($events, $this->questions(6));
        $this->assertSame(0, $result['gap_count']);
    }

    public function test_low_accuracy_finds_gap_and_new_practice_moves_it_to_practising(): void
    {
        $events = collect();
        for ($i = 1; $i <= 5; $i++) {
            $events->push($this->event($i, $i, false, '2026-01-0'.$i));
        }
        $events->push($this->event(6, 6, true, '2026-01-10'));

        $result = app(LearningGapEngine::class)->build($events, $this->questions(12));
        $this->assertSame(1, $result['gap_count']);
        $this->assertSame('practising', $result['gaps'][0]['status']);
        $this->assertSame(1, $result['gaps'][0]['practice']['new_questions_answered']);
    }

    public function test_gap_is_fixed_only_after_practice_and_delayed_confirmation(): void
    {
        $events = collect();
        for ($i = 1; $i <= 5; $i++) {
            $events->push($this->event($i, $i, false, '2026-01-0'.$i));
        }
        for ($i = 6; $i <= 10; $i++) {
            $events->push($this->event($i, $i, true, '2026-01-'.(10 + $i)));
        }
        for ($i = 11; $i <= 15; $i++) {
            $events->push($this->event($i, $i, true, '2026-02-'.(10 + $i)));
        }

        $result = app(LearningGapEngine::class)->build($events, $this->questions(20));
        $this->assertSame('fixed', $result['gaps'][0]['status']);
        $this->assertNotNull($result['gaps'][0]['practice']['confirmation_accuracy_percentage']);
    }

    private function event(int $id, int $questionId, bool $correct, string $date): object
    {
        return (object) [
            'id' => $id,
            'question_id' => $questionId,
            'question_revision_id' => 1,
            'topic_id' => 7,
            'sub_topic_id' => null,
            'is_correct' => $correct,
            'event_at' => $date.' 12:00:00',
            'source_order' => 0,
        ];
    }

    private function questions(int $count): Collection
    {
        return collect(range(1, $count))->map(fn ($id) => (object) [
            'id' => $id,
            'topic_id' => 7,
            'sub_topic_id' => null,
        ]);
    }
}
