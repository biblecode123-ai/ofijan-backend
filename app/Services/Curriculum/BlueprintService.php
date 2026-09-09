<?php

namespace App\Services\Curriculum;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintOutcome;
use App\Models\BlueprintArea;
use App\Models\BlueprintCompetency;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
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
            'areas' => $this->getAreasInventory($blueprintId),
        ];
    }

    /**
     * Required-vs-available question inventory for the areas/competencies
     * structure the CMS builder manages.
     *
     * Required  = the competency's configured question_count.
     * Available = questions anchored to the competency's curriculum ref,
     *             matching at the most specific level present (subtopic,
     *             topic, chapter). Counts split into total and approved.
     *             Pivot-linked (blueprint_question) counts are reported
     *             separately as explicit_links.
     *
     * Computed with grouped aggregate queries — no per-row counting.
     */
    private function getAreasInventory(int $blueprintId): array
    {
        $areas = BlueprintArea::with(['competencies:id,blueprint_area_id,chapter_id,topic_id,sub_topic_id,name,question_count,learning_domain'])
            ->where('blueprint_id', $blueprintId)
            ->orderBy('order_index')
            ->get(['id', 'course_id', 'name', 'weight_percentage', 'is_active']);

        if ($areas->isEmpty()) {
            return [];
        }

        $competencyIds = $areas->flatMap->competencies->pluck('id')->all();
        $explicitCounts = $competencyIds
            ? DB::table('blueprint_question')->selectRaw('competency_id, COUNT(*) as total')
                ->whereIn('competency_id', $competencyIds)->groupBy('competency_id')
                ->pluck('total', 'competency_id')
            : collect();

        // One grouped query: questions joined through their curriculum anchor
        // (topic -> chapter -> course), bucketed per area/topic/subtopic.
        $rows = Question::query()
            ->join('topics', 'topics.id', '=', 'questions.topic_id')
            ->join('chapters', 'chapters.id', '=', 'topics.chapter_id')
            ->join('blueprint_areas', 'blueprint_areas.course_id', '=', 'chapters.course_id')
            ->where('blueprint_areas.blueprint_id', $blueprintId)
            ->selectRaw('blueprint_areas.id as area_id, questions.sub_topic_id, questions.topic_id, questions.approved, COUNT(*) as total')
            ->groupBy('blueprint_areas.id', 'questions.sub_topic_id', 'questions.topic_id', 'questions.approved')
            ->get();

        // buckets[areaId][topicId][subTopicId or 0] = [all => n, approved => n]
        $buckets = [];
        foreach ($rows as $row) {
            $subKey = $row->sub_topic_id ?? 0;
            $buckets[$row->area_id][$row->topic_id][$subKey] ??= ['all' => 0, 'approved' => 0];
            $buckets[$row->area_id][$topicKey][$subKey]['all'] += $row->total;
            if ($row->approved) {
                $buckets[$row->area_id][$topicKey][$subKey]['approved'] += $row->total;
            }
        }

        // Chapters of every referenced competency — needed to expand
        // chapter-anchored competencies into their topic buckets.
        $chapterIds = $areas->flatMap->competencies->pluck('chapter_id')->filter()->unique()->values()->all();
        $chapterTopics = $chapterIds
            ? DB::table('topics')->whereIn('chapter_id', $chapterIds)->get(['id', 'chapter_id'])->groupBy('chapter_id')
            : collect();

        return $areas->map(function (BlueprintArea $area) use ($buckets, $chapterTopics, $explicitCounts) {
            $areaBuckets = $buckets[$area->id] ?? [];

            $competencies = $area->competencies->map(function ($c) use ($areaBuckets, $chapterTopics, $explicitCounts) {
                $all = 0;
                $approved = 0;

                if ($c->topic_id !== null) {
                    // Topic-level match: this topic's subtopic buckets plus
                    // questions directly on the topic (sub_topic_id null).
                    foreach ($areaBuckets[$c->topic_id] ?? [] as $subCounts) {
                        $all += $subCounts['all'];
                        $approved += $subCounts['approved'];
                    }
                } elseif ($c->chapter_id !== null) {
                    // Chapter-level match: aggregate the buckets of every
                    // topic registered under the chapter.
                    foreach ($chapterTopics->get($c->chapter_id, collect()) as $t) {
                        foreach ($areaBuckets[$t->id] ?? [] as $subCounts) {
                            $all += $subCounts['all'];
                            $approved += $subCounts['approved'];
                        }
                    }
                }

                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'learning_domain' => $c->learning_domain,
                    'required_questions' => (int) $c->question_count,
                    'available_questions' => $all,
                    'available_approved' => $approved,
                    'explicit_links' => (int) ($explicitCounts[$c->id] ?? 0),
                ];
            });

            return [
                'id' => $area->id,
                'name' => $area->name,
                'course_id' => $area->course_id,
                'weight_percentage' => $area->weight_percentage,
                'is_active' => (bool) $area->is_active,
                'required_questions' => (int) $competencies->sum('required_questions'),
                'available_questions' => (int) $competencies->sum('available_questions'),
                'competencies' => $competencies->all(),
            ];
        })->all();
    }
}
