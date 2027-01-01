<?php

namespace App\Services\Curriculum;

use App\Models\Blueprint;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\Topic;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BlueprintStudyPlanGeneratorService
{
    /**
     * Generate study plan targets and tasks for an entrance_exam plan.
     *
     * 1. Reads the stream config to find which subjects are required.
     * 2. Looks up Course records matching those subject names.
     * 3. Creates a StudyPlanTarget (target_type=course) for each found course.
     * 4. Expands chapters/topics from those courses into atomic study units.
     * 5. Distributes units across the plan's available time slots.
     */
    public function generateForEntranceExam(StudyPlan $studyPlan): Collection
    {
        $stream = $studyPlan->stream;

        if (! $stream) {
            return collect();
        }

        $subjectNames = config("entrance_exam.streams.{$stream}", []);

        if (empty($subjectNames)) {
            return collect();
        }

        // Look up courses by name (case-insensitive)
        $courses = Course::whereIn(
            \Illuminate\Support\Facades\DB::raw('LOWER(name)'),
            array_map('strtolower', $subjectNames)
        )->where('is_active', true)->get();

        if ($courses->isEmpty()) {
            return collect();
        }

        // Create study plan targets for each course
        $targets = $courses->map(fn (Course $course) => [
            'target_type' => 'course',
            'course_id'   => $course->id,
        ]);
        $studyPlan->targets()->createMany($targets->toArray());

        // Reload targets with relationships
        $studyPlan->load(['targets.course', 'availabilities']);

        $availabilities = $studyPlan->availabilities;
        $planTargets    = $studyPlan->targets;

        if ($availabilities->isEmpty() || $planTargets->isEmpty()) {
            return collect();
        }

        // Build available time slots from today to exam_date
        $slots = $this->buildSlots($studyPlan);

        if ($slots->isEmpty()) {
            return collect();
        }

        // Expand targets into atomic study units
        $units = $this->expandTargets($planTargets);

        if ($units->isEmpty()) {
            return collect();
        }

        // Distribute units across slots
        $taskRows = $this->distributeUnitsToSlots($units, $slots, $studyPlan->id);

        StudyPlanTask::insert($taskRows);

        return StudyPlanTask::where('study_plan_id', $studyPlan->id)
            ->orderBy('scheduled_date')
            ->orderBy('start_time')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Generate study plan tasks for an exit_exam plan using the department's active blueprint.
     * Loads the blueprint, finds all courses in the department, creates targets, expands, distributes.
     */
    public function generateForExitExam(StudyPlan $studyPlan): Collection
    {
        $blueprint = Blueprint::where('department_id', $studyPlan->department_id)
            ->where('is_active', true)
            ->orderByDesc('id')
            ->first();

        $courses = Course::whereHas('departments', fn ($query) =>
                $query->where('departments.id', $studyPlan->department_id)
            )
            ->where('is_active', true)
            ->with(['chapters' => function ($query) {
                $query->where('is_active', true)->orderBy('order_index');
            }, 'chapters.topics' => function ($query) {
                $query->where('is_active', true)->orderBy('order_index');
            }])
            ->orderBy('name')
            ->get();

        if ($courses->isEmpty() || $studyPlan->availabilities->isEmpty()) {
            return collect();
        }

        $slots = $this->buildSlots($studyPlan);
        if ($slots->isEmpty()) {
            return collect();
        }

        $courseTargets = [];
        foreach ($courses as $course) {
            $target = $studyPlan->targets()
                ->where('target_type', 'course')
                ->where('course_id', $course->id)
                ->first();

            if (!$target) {
                $target = $studyPlan->targets()->create([
                    'target_type' => 'course',
                    'course_id' => $course->id,
                ]);
            }

            $courseTargets[$course->id] = $target;
        }

        $courseWeights = $this->getBlueprintCourseWeights($blueprint, $courses);
        $units = $this->buildExitExamTopicUnits($studyPlan, $blueprint, $courses, $courseTargets, $courseWeights);

        if (empty($units)) {
            return collect();
        }

        $performance = \App\Models\StudentTopicPerformance::where('student_id', $studyPlan->student_id)
            ->whereIn('topic_id', collect($units)->pluck('topic_id')->filter()->unique()->values())
            ->get()
            ->keyBy('topic_id');

        foreach ($units as &$unit) {
            $record = !empty($unit['topic_id']) ? ($performance[$unit['topic_id']] ?? null) : null;
            $unit['mastery_score'] = $record ? (float) $record->mastery_score : null;
            $unit['questions_attempted'] = $record ? (int) $record->total_questions : 0;
            $weaknessBoost = ($record && $record->total_questions >= 5)
                ? 1 + (max(0, 70 - (float) $record->mastery_score) / 100)
                : 1;
            $unit['selection_weight'] = max(0.0001, $unit['blueprint_weight'] * $weaknessBoost);
        }
        unset($unit);

        $taskRows = $this->distributeWeightedUnitsToSlots($units, $slots, (int) $studyPlan->id);
        if (empty($taskRows)) {
            return collect();
        }

        StudyPlanTask::insert($taskRows);

        return StudyPlanTask::where('study_plan_id', $studyPlan->id)
            ->orderBy('scheduled_date')
            ->orderBy('start_time')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Course weights come from the active blueprint first, then the legacy
     * theme/course blueprint records. Unmapped courses remain represented.
     */
    private function getBlueprintCourseWeights(?Blueprint $blueprint, Collection $courses): array
    {
        $weights = [];

        if ($blueprint) {
            $areas = \App\Models\BlueprintArea::where('blueprint_id', $blueprint->id)
                ->where('is_active', true)
                ->whereNotNull('course_id')
                ->get();

            foreach ($areas as $area) {
                $weights[$area->course_id] = ($weights[$area->course_id] ?? 0) + max(0, (float) $area->weight_percentage);
            }

            if (empty(array_filter($weights))) {
                $legacy = \App\Models\BlueprintCourse::whereHas('theme', fn ($query) =>
                        $query->where('blueprint_id', $blueprint->id)
                    )
                    ->with('theme')
                    ->get();

                foreach ($legacy as $row) {
                    $themeShare = max(0, (float) ($row->theme?->theme_share_percentage ?? 100));
                    $courseShare = max(0, (float) $row->weight_percentage);
                    $weights[$row->course_id] = ($weights[$row->course_id] ?? 0) + (($themeShare * $courseShare) / 100);
                }
            }

            if (empty(array_filter($weights))) {
                $legacyItems = \App\Models\BlueprintItem::where('blueprint_id', $blueprint->id)->get();
                foreach ($legacyItems as $item) {
                    $value = $item->weight_percentage !== null
                        ? max(0, (float) $item->weight_percentage)
                        : max(0, (float) $item->question_count);
                    $weights[$item->course_id] = ($weights[$item->course_id] ?? 0) + $value;
                }
            }
        }

        $knownWeights = array_filter($weights, fn ($weight) => (float) $weight > 0);
        $fallbackWeight = count($knownWeights) > 0
            ? array_sum($knownWeights) / count($knownWeights)
            : 1;

        foreach ($courses as $course) {
            if (!isset($weights[$course->id]) || $weights[$course->id] <= 0) {
                // A course omitted from blueprint mapping still gets a fair
                // baseline share instead of being silently reduced to 1%.
                $weights[$course->id] = $fallbackWeight;
            }
        }

        return $weights;
    }

    /**
     * Expand the approved blueprint curriculum into topic-level study units.
     * Competency and outcome references take precedence; unmapped blueprint
     * areas fall back to the registered course -> chapter -> topic hierarchy.
     */
    private function buildExitExamTopicUnits(
        StudyPlan $studyPlan,
        ?Blueprint $blueprint,
        Collection $courses,
        array $courseTargets,
        array $courseWeights
    ): array {
        $areasByCourse = collect();
        $legacyOutcomesByCourse = collect();
        $legacyItemsByCourse = collect();

        if ($blueprint) {
            $areasByCourse = \App\Models\BlueprintArea::where('blueprint_id', $blueprint->id)
                ->where('is_active', true)
                ->with('competencies')
                ->get()
                ->filter(fn ($area) => $area->course_id)
                ->groupBy('course_id');

            $legacyOutcomesByCourse = \App\Models\BlueprintOutcome::whereHas('blueprintCourse.theme', fn ($query) =>
                    $query->where('blueprint_id', $blueprint->id)
                )
                ->with('blueprintCourse')
                ->get()
                ->groupBy(fn ($outcome) => $outcome->blueprintCourse?->course_id);

            $legacyItemsByCourse = \App\Models\BlueprintItem::where('blueprint_id', $blueprint->id)
                ->get()
                ->groupBy('course_id');
        }

        $units = [];

        foreach ($courses as $course) {
            $candidates = [];
            $addCandidate = function (
                string $targetType,
                int $targetId,
                ?int $topicId,
                string $title,
                string $description,
                float $weight
            ) use (&$candidates) {
                if ($targetId <= 0) {
                    return;
                }

                $key = $targetType . ':' . $targetId;
                if (!isset($candidates[$key])) {
                    $candidates[$key] = [
                        'target_type' => $targetType,
                        'target_value' => $targetId,
                        'topic_id' => $topicId,
                        'course_id' => null,
                        'course_name' => null,
                        'title' => $title,
                        'description' => $description,
                        'local_weight' => 0,
                    ];
                }

                $candidates[$key]['local_weight'] += max(0.0001, $weight);
            };

            foreach (($areasByCourse[$course->id] ?? collect()) as $area) {
                foreach ($area->competencies as $competency) {
                    $weight = max(1, (int) $competency->question_count);

                    if ($competency->sub_topic_id) {
                        $subTopic = \App\Models\SubTopic::with('topic')->where('is_active', true)->find($competency->sub_topic_id);
                        if ($subTopic) {
                            $addCandidate(
                                'sub_topic',
                                (int) $subTopic->id,
                                $subTopic->topic_id ? (int) $subTopic->topic_id : null,
                                $subTopic->name ?: ($subTopic->title ?: 'Subtopic'),
                                'Blueprint competency: ' . ($competency->name ?: ($subTopic->name ?: 'Subtopic')),
                                $weight
                            );
                        }
                    } elseif ($competency->topic_id) {
                        $topic = Topic::where('is_active', true)->find($competency->topic_id);
                        if ($topic) {
                            $addCandidate(
                                'topic',
                                (int) $topic->id,
                                (int) $topic->id,
                                $topic->topic_name,
                                'Blueprint competency: ' . ($competency->name ?: $topic->topic_name),
                                $weight
                            );
                        }
                    } elseif ($competency->chapter_id) {
                        $chapterTopics = Topic::where('chapter_id', $competency->chapter_id)
                            ->where('is_active', true)
                            ->orderBy('order_index')
                            ->get();
                        foreach ($chapterTopics as $topic) {
                            $addCandidate(
                                'topic',
                                (int) $topic->id,
                                (int) $topic->id,
                                $topic->topic_name,
                                'Blueprint competency: ' . ($competency->name ?: $topic->topic_name),
                                $weight / max(1, $chapterTopics->count())
                            );
                        }
                    }
                }
            }

            // Use legacy outcomes only when this course has no mapped
            // competency units. This avoids double-counting the same topic
            // when a department has both old and new blueprint records.
            if (empty($candidates)) {
                foreach (($legacyOutcomesByCourse[$course->id] ?? collect()) as $outcome) {
                    $weight = max(0.0001, (float) $outcome->outcome_share_percentage);
                    if ($outcome->subtopic_id) {
                        $subTopic = \App\Models\SubTopic::with('topic')->where('is_active', true)->find($outcome->subtopic_id);
                        if ($subTopic) {
                            $addCandidate('sub_topic', (int) $subTopic->id, $subTopic->topic_id ? (int) $subTopic->topic_id : null,
                                $subTopic->name ?: ($subTopic->title ?: 'Subtopic'), 'Blueprint outcome: ' . $outcome->objective_statement, $weight);
                        }
                    } elseif ($outcome->topic_id) {
                        $topic = Topic::where('is_active', true)->find($outcome->topic_id);
                        if ($topic) {
                            $addCandidate('topic', (int) $topic->id, (int) $topic->id, $topic->topic_name,
                                'Blueprint outcome: ' . $outcome->objective_statement, $weight);
                        }
                    } elseif ($outcome->chapter_id) {
                        $chapterTopics = Topic::where('chapter_id', $outcome->chapter_id)->where('is_active', true)->get();
                        foreach ($chapterTopics as $topic) {
                            $addCandidate('topic', (int) $topic->id, (int) $topic->id, $topic->topic_name,
                                'Blueprint outcome: ' . $outcome->objective_statement, $weight / max(1, $chapterTopics->count()));
                        }
                    }
                }
    
            }

            // Legacy blueprint_items provide chapter-level question counts.
            if (empty($candidates)) {
                foreach (($legacyItemsByCourse[$course->id] ?? collect()) as $item) {
                    $chapter = \App\Models\Chapter::with('topics')->find($item->chapter_id);
                    if (!$chapter) {
                        continue;
                    }
                    $chapterTopics = $chapter->topics->where('is_active', true);
                    foreach ($chapterTopics as $topic) {
                        $itemWeight = $item->weight_percentage !== null
                            ? (float) $item->weight_percentage
                            : max(1, (int) $item->question_count);
                        $addCandidate('topic', (int) $topic->id, (int) $topic->id, $topic->topic_name,
                            'Blueprint chapter: ' . $chapter->name, $itemWeight / max(1, $chapterTopics->count()));
                    }
                }
            }

            // No curriculum references in the blueprint: cover every active topic in the course.
            if (empty($candidates)) {
                foreach ($course->chapters as $chapter) {
                    foreach ($chapter->topics as $topic) {
                        $addCandidate('topic', (int) $topic->id, (int) $topic->id, $topic->topic_name,
                            'Study topic from ' . $chapter->name . '.', 1);
                    }
                }
            }

            // A course with no topics still gets a scheduled chapter/course session.
            if (empty($candidates)) {
                if ($course->chapters->isNotEmpty()) {
                    foreach ($course->chapters as $chapter) {
                        $key = 'chapter:' . $chapter->id;
                        $candidates[$key] = [
                            'target_type' => 'chapter',
                            'target_value' => (int) $chapter->id,
                            'topic_id' => null,
                            'course_id' => null,
                            'course_name' => null,
                            'title' => $chapter->name,
                            'description' => 'Cover chapter ' . $chapter->name . ' in ' . $course->name . '.',
                            'local_weight' => 1,
                        ];
                    }
                } else {
                    $candidates['course:' . $course->id] = [
                        'target_type' => 'course',
                        'target_value' => (int) $course->id,
                        'topic_id' => null,
                        'course_id' => null,
                        'course_name' => null,
                        'title' => $course->name,
                        'description' => 'Cover the core content of ' . $course->name . '.',
                        'local_weight' => 1,
                    ];
                }
            }

            $localTotal = array_sum(array_column($candidates, 'local_weight'));
            $courseWeight = max(0.0001, (float) ($courseWeights[$course->id] ?? 1));

            foreach ($candidates as $candidate) {
                $candidate['course_id'] = (int) $course->id;
                $candidate['course_name'] = $course->name;
                $candidate['blueprint_weight'] = $localTotal > 0
                    ? ($courseWeight * ($candidate['local_weight'] / $localTotal))
                    : $courseWeight;
                $candidate['course_weight'] = $courseWeight;
                $candidate['local_weight'] = max(0.0001, (float) $candidate['local_weight']);

                $target = $studyPlan->targets()
                    ->where('target_type', $candidate['target_type'])
                    ->where($candidate['target_type'] === 'course' ? 'course_id' :
                        ($candidate['target_type'] === 'chapter' ? 'chapter_id' :
                            ($candidate['target_type'] === 'sub_topic' ? 'sub_topic_id' : 'topic_id')),
                        $candidate['target_value'])
                    ->first();

                if (!$target) {
                    $targetFields = [
                        'target_type' => $candidate['target_type'],
                        'course_id' => null,
                        'chapter_id' => null,
                        'topic_id' => null,
                        'sub_topic_id' => null,
                    ];
                    $column = $candidate['target_type'] === 'course' ? 'course_id' :
                        ($candidate['target_type'] === 'chapter' ? 'chapter_id' :
                            ($candidate['target_type'] === 'sub_topic' ? 'sub_topic_id' : 'topic_id'));
                    $targetFields[$column] = $candidate['target_value'];
                    $target = $studyPlan->targets()->create($targetFields);
                }

                $candidate['target_id'] = (int) $target->id;
                $candidate['title'] = trim($candidate['title']);
                $units[] = $candidate;
            }
        }

        $departmentCourseIds = $courses->pluck('id')->map(fn ($id) => (int) $id)->all();
        $totalCourseWeight = collect($courseWeights)->only($departmentCourseIds)->sum();
        if ($totalCourseWeight <= 0) {
            $totalCourseWeight = count($courses);
        }

        foreach ($units as &$unit) {
            $unit['blueprint_weight'] = ($unit['course_weight'] / $totalCourseWeight)
                * ($unit['local_weight'] / max(0.0001, $this->getCourseLocalWeightTotal($units, $unit['course_id']))) * 100;
        }
        unset($unit);

        return $units;
    }

    private function getCourseLocalWeightTotal(array $units, int $courseId): float
    {
        $total = 0;
        foreach ($units as $unit) {
            if ((int) $unit['course_id'] === $courseId) {
                $total += (float) $unit['local_weight'];
            }
        }
        return $total;
    }

    /**
     * Allocate the available sessions by blueprint weight. Every represented
     * topic gets a first learning session when capacity permits; remaining
     * sessions become practice and spaced-revision tasks.
     */
    private function distributeWeightedUnitsToSlots(array $units, Collection $slots, int $studyPlanId): array
    {
        $slotCount = $slots->count();
        if ($slotCount === 0 || empty($units)) {
            return [];
        }

        $courseGroups = collect($units)->groupBy('course_id');
        $courseWeights = [];
        foreach ($courseGroups as $courseId => $group) {
            $courseWeights[$courseId] = (float) $group->first()['course_weight'];
        }

        $courseCounts = $this->allocateCounts($courseWeights, $slotCount, $courseGroups->count());
        $unitCounts = [];
        foreach ($courseGroups as $courseId => $group) {
            $groupWeights = [];
            foreach ($group as $index => $unit) {
                $groupWeights[$index] = (float) $unit['selection_weight'];
            }
            $unitCounts[$courseId] = $this->allocateCounts(
                $groupWeights,
                $courseCounts[$courseId] ?? 0,
                $group->count()
            );
        }

        $entries = [];
        $unitKeys = [];
        foreach ($courseGroups as $courseId => $group) {
            foreach ($group->values() as $index => $unit) {
                $count = $unitCounts[$courseId][$index] ?? 0;
                if ($count <= 0) {
                    continue;
                }
                $unitKey = $courseId . ':' . $index;
                $unitKeys[$unitKey] = ['unit' => $unit, 'count' => $count, 'assigned' => 0];
                $entries[] = $unitKey;
            }
        }

        $rows = [];
        $now = now()->toDateTimeString();
        $slotOrders = array_fill(0, $slotCount, 0);

        for ($i = 0; $i < $slotCount; $i++) {
            $availableKeys = array_filter($entries, fn ($key) => $unitKeys[$key]['assigned'] < $unitKeys[$key]['count']);
            if (empty($availableKeys)) {
                break;
            }

            usort($availableKeys, function ($a, $b) use ($unitKeys) {
                $ratioA = $unitKeys[$a]['assigned'] / $unitKeys[$a]['count'];
                $ratioB = $unitKeys[$b]['assigned'] / $unitKeys[$b]['count'];
                if (abs($ratioA - $ratioB) > 0.000001) {
                    return $ratioA <=> $ratioB;
                }
                return $unitKeys[$b]['unit']['selection_weight'] <=> $unitKeys[$a]['unit']['selection_weight'];
            });

            $key = reset($availableKeys);
            $unitKeys[$key]['assigned']++;
            $occurrence = $unitKeys[$key]['assigned'];
            $unit = $unitKeys[$key]['unit'];
            $slot = $slots[$i];
            $slotOrders[$i]++;

            $taskType = $occurrence === 1 ? 'learn' : ($occurrence === 2 ? 'practice' : 'revision');
            $titlePrefix = $taskType === 'learn' ? 'Learn' : ($taskType === 'practice' ? 'Practice' : 'Revise');
            $minutes = max(15, (int) round(Carbon::parse($slot['start_time'])->diffInMinutes(Carbon::parse($slot['end_time']))));

            $rows[] = [
                'study_plan_id' => $studyPlanId,
                'study_plan_target_id' => $unit['target_id'],
                'title' => $titlePrefix . ': ' . $unit['title'],
                'description' => $this->descriptionForTaskType($taskType, $unit),
                'task_type' => $taskType,
                'blueprint_weight' => round((float) $unit['blueprint_weight'], 4),
                'scheduled_date' => $slot['date'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
                'planned_minutes' => $minutes,
                'status' => 'pending',
                'sort_order' => $slotOrders[$i],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    private function allocateCounts(array $weights, int $total, int $minimumEach): array
    {
        $keys = array_keys($weights);
        $counts = array_fill_keys($keys, 0);
        if ($total <= 0 || empty($keys)) {
            return $counts;
        }

        $minimumEach = min($minimumEach, count($keys), $total);
        $remaining = $total - $minimumEach;
        $priorityKeys = $keys;
        usort($priorityKeys, fn ($a, $b) => (float) $weights[$b] <=> (float) $weights[$a]);
        foreach (array_slice($priorityKeys, 0, $minimumEach) as $key) {
            $counts[$key] = 1;
        }

        if ($remaining <= 0) {
            return $counts;
        }

        $weightTotal = array_sum(array_map(fn ($key) => max(0.0001, (float) $weights[$key]), $keys));
        $fractions = [];
        $allocated = 0;
        foreach ($keys as $key) {
            $share = ($remaining * max(0.0001, (float) $weights[$key])) / $weightTotal;
            $whole = (int) floor($share);
            $counts[$key] += $whole;
            $allocated += $whole;
            $fractions[$key] = $share - $whole;
        }

        arsort($fractions);
        $left = $remaining - $allocated;
        foreach (array_slice(array_keys($fractions), 0, $left) as $key) {
            $counts[$key]++;
        }

        return $counts;
    }

    private function descriptionForTaskType(string $taskType, array $unit): string
    {
        $course = $unit['course_name'];
        $topic = $unit['title'];
        $weight = round((float) $unit['blueprint_weight'], 1);

        if ($taskType === 'learn') {
            return "Study {$topic} in {$course}. This topic represents approximately {$weight}% of the mapped blueprint workload. Review the linked notes and learning objectives.";
        }
        if ($taskType === 'practice') {
            return "Answer topic-specific Exit Exam questions for {$topic}. Review every incorrect answer and its explanation.";
        }

        $mastery = $unit['mastery_score'];
        if ($mastery !== null && $unit['questions_attempted'] >= 5) {
            return "Targeted revision for {$topic}. Your measured accuracy is {$mastery}% after {$unit['questions_attempted']} questions.";
        }

        return "Spaced revision for {$topic}. Recall the main concepts, then complete another topic-specific question set.";
    }


    /**
     * Build a flat list of available [date, start_time, end_time] slots
     * from today until exam_date (or 30 days if no exam_date).
     */
    private function buildSlots(StudyPlan $plan): Collection
    {
        $availabilities = $plan->availabilities->groupBy('day_of_week');
        // Study-plan dates are calendar dates, not UTC timestamps. Use the
        // platform's student timezone so a student in Ethiopia does not see
        // today's sessions shifted to yesterday around local midnight.
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $start = Carbon::now($timezone)->startOfDay();
        $examDate = $plan->exam_date
            ? Carbon::parse($plan->exam_date->format('Y-m-d'), $timezone)->startOfDay()
            : null;
        $end = $examDate
            ? $examDate->copy()->subDay()
            : $start->copy()->addDays(30);

        if ($end->lt($start)) {
            return collect();
        }

        $slots = collect();
        $date = $start->copy();
        $now = Carbon::now($timezone);

        while ($date->lte($end)) {
            $intervals = [];
            $dayOfWeek = $date->dayOfWeek;

            if ($availabilities->has($dayOfWeek)) {
                foreach ($availabilities[$dayOfWeek] as $availability) {
                    $slotStart = Carbon::parse($date->toDateString() . ' ' . $availability->start_time, $timezone);
                    $slotEnd = Carbon::parse($date->toDateString() . ' ' . $availability->end_time, $timezone);

                    if ($date->isSameDay($now)) {
                        if ($slotEnd->lte($now)) {
                            continue;
                        }
                        if ($slotStart->lt($now)) {
                            $slotStart = $now->copy();
                        }
                    }

                    if ($slotEnd->gt($slotStart)) {
                        $intervals[] = [$slotStart, $slotEnd];
                    }
                }
            }

            // Merge duplicate or overlapping availability records first. The
            // same minute must never be allocated to two study tasks.
            usort($intervals, fn ($a, $b) => $a[0]->getTimestamp() <=> $b[0]->getTimestamp());
            $merged = [];
            foreach ($intervals as [$slotStart, $slotEnd]) {
                $last = count($merged) - 1;
                if ($last >= 0 && $slotStart->lte($merged[$last][1])) {
                    if ($slotEnd->gt($merged[$last][1])) {
                        $merged[$last][1] = $slotEnd;
                    }
                    continue;
                }
                $merged[] = [$slotStart, $slotEnd];
            }

            // A long availability window becomes manageable study blocks,
            // separated by a ten-minute break. Very short leftover fragments
            // are intentionally left unscheduled instead of creating tiny tasks.
            foreach ($merged as [$windowStart, $windowEnd]) {
                $cursor = $windowStart->copy();
                $remainingMinutes = (int) $cursor->diffInMinutes($windowEnd);

                while ($remainingMinutes >= 25) {
                    $blockMinutes = min(50, $remainingMinutes);
                    if ($remainingMinutes > 50) {
                        $blockMinutes = 50;
                    }

                    $blockEnd = $cursor->copy()->addMinutes($blockMinutes);
                    $slots->push([
                        'date' => $date->toDateString(),
                        'start_time' => $cursor->format('H:i:s'),
                        'end_time' => $blockEnd->format('H:i:s'),
                    ]);

                    $remainingMinutes -= $blockMinutes;
                    $cursor = $blockEnd;

                    if ($remainingMinutes >= 25) {
                        $breakMinutes = min(10, max(0, $remainingMinutes - 25));
                        $cursor->addMinutes($breakMinutes);
                        $remainingMinutes -= $breakMinutes;
                    } else {
                        break;
                    }
                }
            }

            $date->addDay();
        }

        return $slots;
    }

    /**
     * Expand each target into atomic study units (same logic as StudyPlanTaskGeneratorService).
     */
    private function expandTargets(Collection $targets): Collection
    {
        $units = collect();

        foreach ($targets as $target) {
            switch ($target->target_type) {
                case 'course':
                    if ($target->course) {
                        $chapters = Chapter::where('course_id', $target->course_id)
                            ->where('is_active', true)
                            ->orderBy('order_index')
                            ->get();

                        if ($chapters->isEmpty()) {
                            $units->push([
                                'target_id'   => $target->id,
                                'title'       => 'Study ' . $target->course->name,
                                'description' => 'Cover full course: ' . $target->course->name,
                            ]);
                        } else {
                            foreach ($chapters as $chapter) {
                                $units->push([
                                    'target_id'   => $target->id,
                                    'title'       => $target->course->name . ' — ' . $chapter->name,
                                    'description' => 'Study chapter: ' . $chapter->name
                                        . ' (' . $target->course->name . ')',
                                ]);
                            }
                        }
                    }
                    break;

                case 'chapter':
                    if ($target->chapter) {
                        $topics = Topic::where('chapter_id', $target->chapter_id)
                            ->where('is_active', true)
                            ->get();

                        if ($topics->isEmpty()) {
                            $units->push([
                                'target_id'   => $target->id,
                                'title'       => 'Study ' . $target->chapter->name,
                                'description' => 'Cover full chapter: ' . $target->chapter->name,
                            ]);
                        } else {
                            foreach ($topics as $topic) {
                                $units->push([
                                    'target_id'   => $target->id,
                                    'title'       => $target->chapter->name . ' — ' . $topic->topic_name,
                                    'description' => 'Study topic: ' . $topic->topic_name
                                        . ' (Chapter: ' . $target->chapter->name . ')',
                                ]);
                            }
                        }
                    }
                    break;

                case 'topic':
                    if ($target->topic) {
                        $units->push([
                            'target_id'   => $target->id,
                            'title'       => 'Study ' . $target->topic->topic_name,
                            'description' => 'Focus on topic: ' . $target->topic->topic_name,
                        ]);
                    }
                    break;
            }
        }

        return $units;
    }

    /**
     * Expand targets weighted by blueprint area percentages.
     * Areas with higher weight_percentage get proportionally more study units.
     */
    private function expandTargetsWithBlueprint(Collection $targets, Blueprint $blueprint): Collection
    {
        // Start with the standard expansion
        $baseUnits = $this->expandTargets($targets);

        if ($baseUnits->isEmpty()) {
            return $baseUnits;
        }

        $blueprint->load('themes');
        $themes = $blueprint->themes;

        if ($themes->isEmpty()) {
            return $baseUnits;
        }

        // Sort themes by weight descending – higher weight themes get more repetitions
        $sortedThemes = $themes->sortByDesc('theme_share_percentage')->values();
        $maxWeight   = $sortedThemes->max('theme_share_percentage');

        if ($maxWeight <= 0) {
            return $baseUnits;
        }

        // Annotate each unit with a priority based on its theme weight
        // Units that match a blueprint theme name in their title get priority
        $weightedUnits = collect();
        foreach ($baseUnits as $unit) {
            $priority = 1;
            foreach ($sortedThemes as $theme) {
                if (stripos($unit['title'], $theme->name) !== false) {
                    // Scale: theme weight -> number of times this unit appears
                    $priority = max(1, (int) round($theme->theme_share_percentage / $maxWeight * 3));
                    break;
                }
            }
            // Repeat high-priority units to give them more study time
            for ($i = 0; $i < $priority; $i++) {
                $weightedUnits->push($unit);
            }
        }

        return $weightedUnits;
    }

    /**
     * Distribute study units across slots using round-robin.
     */
    private function distributeUnitsToSlots(Collection $units, Collection $slots, int $studyPlanId): array
    {
        $now       = now()->toDateTimeString();
        $rows      = [];
        $unitList  = $units->values()->all();
        $unitCount = count($unitList);
        $slotCount = $slots->count();

        $slotOrders = array_fill(0, $slotCount, 0);

        for ($i = 0; $i < $unitCount; $i++) {
            $slotIndex = $i % $slotCount;
            $slot      = $slots[$slotIndex];
            $unit      = $unitList[$i];
            $slotOrders[$slotIndex]++;

            $rows[] = [
                'study_plan_id'        => $studyPlanId,
                'study_plan_target_id' => $unit['target_id'],
                'title'                => $unit['title'],
                'description'          => $unit['description'],
                'scheduled_date'       => $slot['date'],
                'start_time'           => $slot['start_time'],
                'end_time'             => $slot['end_time'],
                'status'               => 'pending',
                'sort_order'            => $slotOrders[$slotIndex],
                'created_at'           => $now,
                'updated_at'           => $now,
            ];
        }

        return $rows;
    }
}
