<?php

namespace App\Services\Curriculum;

use App\Models\Blueprint;
use App\Models\BlueprintArea;
use App\Models\Question;
use App\Models\Exam;
use App\Models\ExamQuestion;
use Illuminate\Support\Collection;

class TestGeneratorService
{
    public function generateFromBlueprint(
        int $blueprintId,
        int $totalQuestions = 50,
        ?string $title = null,
        ?int $createdBy = null,
        ?int $durationMinutes = 120
    ): Exam {
        $blueprint = Blueprint::with('areas.competencies.questions')->findOrFail($blueprintId);
        $selectedQuestionIds = collect();
        $areasWithQuestions = [];

        foreach ($blueprint->areas as $area) {
            $targetCount = max(1, (int) round(($area->weight_percentage / 100) * $totalQuestions));
            $areaQuestions = collect();

            foreach ($area->competencies as $competency) {
                $compTarget = $competency->questions->count();
                if ($compTarget > 0) {
                    $compQuestions = $competency->questions->pluck('id');
                    $pickCount = max(1, (int) round(($compTarget / $area->questions()->count()) * $targetCount));
                    $areaQuestions = $areaQuestions->merge($compQuestions->random(min($pickCount, $compQuestions->count())));
                }
            }

            if ($areaQuestions->isEmpty()) {
                $areaQuestions = $area->questions()->pluck('questions.id');
            }

            $selectedQuestionIds = $selectedQuestionIds->merge($areaQuestions->take($targetCount));
            $areasWithQuestions[] = [
                'area' => $area->name,
                'target' => $targetCount,
                'selected' => $areaQuestions->take($targetCount)->count(),
            ];
        }

        $finalQuestionIds = $selectedQuestionIds->unique()->values();
        $random = $finalQuestionIds->shuffle();

        $exam = Exam::create([
            'title' => $title ?? "Blueprint Exam: {$blueprint->name}",
            'description' => "Auto-generated from blueprint: {$blueprint->name}. Areas: " . collect($areasWithQuestions)->pluck('area')->implode(', '),
            'department_id' => $blueprint->department_id,
            'created_by' => $createdBy ?? auth()->id(),
            'duration_minutes' => $durationMinutes,
            'total_points' => $random->count(),
            'exam_type' => 'curriculum',
            'status' => 'draft',
            'is_active' => false,
        ]);

        foreach ($random as $index => $questionId) {
            ExamQuestion::create([
                'exam_id' => $exam->id,
                'question_id' => $questionId,
                'points' => 1,
                'order_number' => $index + 1,
            ]);
        }

        $exam->load('questions');
        return $exam;
    }

    public function generateWeaknessBasedExam(
        int $userId,
        array $weakAreas,
        int $totalQuestions = 20,
        ?int $createdBy = null,
        ?string $title = null
    ): ?Exam {
        $questionIds = collect();

        foreach ($weakAreas as $area) {
            if (isset($area['type']) && isset($area['id'])) {
                $query = Question::where('approved', true);

                if ($area['type'] === 'topic') {
                    $query->where('topic_id', $area['id']);
                } elseif ($area['type'] === 'chapter') {
                    $query->where('chapter_id', $area['id']);
                } elseif ($area['type'] === 'course') {
                    $query->where('course_id', $area['id']);
                }

                $count = min(isset($area['count']) ? $area['count'] : 5, $totalQuestions / max(1, count($weakAreas)));
                $picked = $query->inRandomOrder()->take((int) $count)->pluck('id');
                $questionIds = $questionIds->merge($picked);
            }
        }

        if ($questionIds->isEmpty()) {
            return null;
        }

        $finalIds = $questionIds->unique()->shuffle()->take($totalQuestions);

        $exam = Exam::create([
            'title' => $title ?? "Weakness-Focused Practice - " . now()->format('M d, Y'),
            'description' => 'Practice exam targeting identified weak areas.',
            'department_id' => auth()->user()->department_id,
            'created_by' => $createdBy ?? auth()->id(),
            'duration_minutes' => $totalQuestions * 3,
            'total_points' => $finalIds->count(),
            'exam_type' => 'practice',
            'status' => 'draft',
            'is_active' => false,
        ]);

        foreach ($finalIds as $index => $questionId) {
            ExamQuestion::create([
                'exam_id' => $exam->id,
                'question_id' => $questionId,
                'points' => 1,
                'order_number' => $index + 1,
            ]);
        }

        return $exam;
    }
}
