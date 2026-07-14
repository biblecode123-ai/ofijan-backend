<?php

namespace App\Services\Curriculum;

use App\Models\Blueprint;
use App\Models\BlueprintArea;
use App\Models\BlueprintCompetency;
use App\Models\Question;
use Illuminate\Support\Collection;

class BlueprintService
{
    public function getBlueprintTree(int $departmentId): Collection
    {
        return Blueprint::where('department_id', $departmentId)
            ->with(['areas.competencies' => function ($q) {
                $q->withCount('questions');
            }])
            ->get();
    }

    public function createBlueprint(array $data): Blueprint
    {
        return Blueprint::create($data);
    }

    public function updateBlueprint(int $id, array $data): Blueprint
    {
        $blueprint = Blueprint::findOrFail($id);
        $blueprint->update($data);
        return $blueprint;
    }

    public function deleteBlueprint(int $id): void
    {
        Blueprint::findOrFail($id)->delete();
    }

    public function createArea(array $data): BlueprintArea
    {
        return BlueprintArea::create($data);
    }

    public function updateArea(int $id, array $data): BlueprintArea
    {
        $area = BlueprintArea::findOrFail($id);
        $area->update($data);
        return $area;
    }

    public function deleteArea(int $id): void
    {
        BlueprintArea::findOrFail($id)->delete();
    }

    public function createCompetency(array $data): BlueprintCompetency
    {
        return BlueprintCompetency::create($data);
    }

    public function updateCompetency(int $id, array $data): BlueprintCompetency
    {
        $comp = BlueprintCompetency::findOrFail($id);
        $comp->update($data);
        return $comp;
    }

    public function deleteCompetency(int $id): void
    {
        BlueprintCompetency::findOrFail($id)->delete();
    }

    public function linkQuestionToBlueprint(int $questionId, int $areaId, ?int $competencyId = null, float $weight = 1.00): void
    {
        $data = [
            'question_id' => $questionId,
            'blueprint_area_id' => $areaId,
            'weight' => $weight,
        ];

        if ($competencyId) {
            $data['competency_id'] = $competencyId;
        }

        \Illuminate\Support\Facades\DB::table('blueprint_question')->updateOrInsert(
            ['question_id' => $questionId, 'blueprint_area_id' => $areaId],
            $data
        );
    }

    public function unlinkQuestionFromBlueprint(int $questionId, int $areaId): void
    {
        \Illuminate\Support\Facades\DB::table('blueprint_question')
            ->where('question_id', $questionId)
            ->where('blueprint_area_id', $areaId)
            ->delete();
    }

    public function getBlueprintCoverage(int $blueprintId): array
    {
        $blueprint = Blueprint::with('areas.competencies.questions')->findOrFail($blueprintId);

        $totalQuestions = 0;
        $areaCoverage = [];

        foreach ($blueprint->areas as $area) {
            $areaQuestionCount = $area->questions()->count();
            $totalQuestions += $areaQuestionCount;
            $competencyCoverage = [];

            foreach ($area->competencies as $comp) {
                $compQuestionCount = $comp->questions()->count();
                $questionIds = $comp->questions->pluck('id')->toArray();
                $competencyCoverage[] = [
                    'id' => $comp->id,
                    'name' => $comp->name,
                    'question_count' => $compQuestionCount,
                    'question_ids' => $questionIds,
                ];
            }

            $areaCoverage[] = [
                'id' => $area->id,
                'name' => $area->name,
                'weight_percentage' => $area->weight_percentage,
                'question_count' => $areaQuestionCount,
                'competencies' => $competencyCoverage,
            ];
        }

        $questionIds = $blueprint->areas->flatMap->questions->pluck('id')->unique()->values()->toArray();

        return [
            'blueprint' => $blueprint->only(['id', 'name']),
            'total_questions' => count($questionIds),
            'unique_question_ids' => $questionIds,
            'areas' => $areaCoverage,
        ];
    }

    public function getAvailableQuestionsForBlueprint(int $blueprintId, ?int $courseId = null): Collection
    {
        $blueprint = Blueprint::findOrFail($blueprintId);
        $query = Question::whereHas('topic', function ($q) use ($blueprint) {
            $q->whereHas('chapter.course.curriculum', function ($q) use ($blueprint) {
                $q->where('department_id', $blueprint->department_id);
            });
        });

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        return $query->with(['topic', 'course', 'chapter'])->get();
    }
}
