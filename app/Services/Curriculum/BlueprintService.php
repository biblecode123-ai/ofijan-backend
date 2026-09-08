<?php

namespace App\Services\Curriculum;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintOutcome;
use Illuminate\Support\Collection;

class BlueprintService
{
    /** Eager-load payload shared by tree() and show(): curriculum-referencing
     *  areas/competencies (the CMS structure builder) plus the legacy
     *  themes/courses/outcomes structure (study-plan weighting). */
    private function blueprintRelations(): array
    {
        return [
            'areas' => fn ($q) => $q->with([
                'course:id,code,name,slug',
                'competencies' => fn ($cq) => $cq->with([
                    'chapter:id,course_id,name',
                    'topic:id,chapter_id,name',
                    'subTopic:id,topic_id,name',
                ])->orderBy('order_index'),
            ])->orderBy('order_index'),
            'themes.courses' => function ($q) {
                $q->with([
                    'course:id,code,name,credit_hours,slug,description',
                    'itemDistribution',
                    'outcomes.chapter',
                    'outcomes.topic',
                    'outcomes.subtopic',
                ]);
            },
        ];
    }

    public function getBlueprintTree(int $departmentId): Collection
    {
        return Blueprint::where('department_id', $departmentId)
            ->with($this->blueprintRelations())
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

    public function getBlueprint(int $id): Blueprint
    {
        return Blueprint::with($this->blueprintRelations())->findOrFail($id);
    }

    // Theme CRUD
    public function createTheme(array $data): BlueprintTheme
    {
        return BlueprintTheme::create($data);
    }

    public function updateTheme(int $id, array $data): BlueprintTheme
    {
        $theme = BlueprintTheme::findOrFail($id);
        $theme->update($data);
        return $theme;
    }

    public function deleteTheme(int $id): void
    {
        BlueprintTheme::findOrFail($id)->delete();
    }

    // Blueprint Course CRUD
    public function createBlueprintCourse(array $data): BlueprintCourse
    {
        return BlueprintCourse::create($data);
    }

    public function updateBlueprintCourse(int $id, array $data): BlueprintCourse
    {
        $bc = BlueprintCourse::findOrFail($id);
        $bc->update($data);
        return $bc;
    }

    public function deleteBlueprintCourse(int $id): void
    {
        BlueprintCourse::findOrFail($id)->delete();
    }

    // Item Distribution CRUD
    public function upsertItemDistribution(int $blueprintCourseId, array $data): BlueprintItemDistribution
    {
        return BlueprintItemDistribution::updateOrCreate(
            ['blueprint_course_id' => $blueprintCourseId],
            $data
        );
    }

    // Area CRUD (curriculum-referencing: area = Course)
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

    // Competency CRUD (curriculum-referencing: competency = Chapter/Topic/Subtopic)
    public function createCompetency(array $data): BlueprintCompetency
    {
        return BlueprintCompetency::create($data);
    }

    public function updateCompetency(int $id, array $data): BlueprintCompetency
    {
        $competency = BlueprintCompetency::findOrFail($id);
        $competency->update($data);
        return $competency;
    }

    public function deleteCompetency(int $id): void
    {
        BlueprintCompetency::findOrFail($id)->delete();
    }

    // Outcome CRUD
    public function createOutcome(array $data): BlueprintOutcome
    {
        return BlueprintOutcome::create($data);
    }

    public function updateOutcome(int $id, array $data): BlueprintOutcome
    {
        $outcome = BlueprintOutcome::findOrFail($id);
        $outcome->update($data);
        return $outcome;
    }

    public function deleteOutcome(int $id): void
    {
        BlueprintOutcome::findOrFail($id)->delete();
    }

    public function getBlueprintCoverage(int $blueprintId): array
    {
        $blueprint = Blueprint::with([
            'themes.courses.itemDistribution',
            'themes.courses.outcomes',
        ])->withCount([
            'themes.courses.outcomes as outcomes_count',
        ])->findOrFail($blueprintId);

        $totalItems = 0;
        $themeCoverage = [];

        foreach ($blueprint->themes as $theme) {
            $themeItems = 0;
            $courseCoverage = [];

            foreach ($theme->courses as $bc) {
                $dist = $bc->itemDistribution;
                $courseItems = $dist ? $dist->total_items : 0;
                $themeItems += $courseItems;

                $courseCoverage[] = [
                    'id' => $bc->id,
                    'course_name' => $bc->course->name ?? 'Unknown',
                    'weight_percentage' => $bc->weight_percentage,
                    'total_items' => $courseItems,
                    'cognitive_items' => $dist->cognitive_items ?? 0,
                    'affective_items' => $dist->affective_items ?? 0,
                    'psychomotor_items' => $dist->psychomotor_items ?? 0,
                    'outcomes_count' => $bc->outcomes_count ?? $bc->outcomes()->count(),
                ];
            }

            $totalItems += $themeItems;
            $themeCoverage[] = [
                'id' => $theme->id,
                'name' => $theme->name,
                'theme_share_percentage' => $theme->theme_share_percentage,
                'total_items' => $themeItems,
                'courses' => $courseCoverage,
            ];
        }

        return [
            'blueprint' => $blueprint->only(['id', 'name', 'academic_year_ec', 'published_date', 'compiled_by']),
            'total_items' => $totalItems,
            'themes' => $themeCoverage,
        ];
    }
}
