<?php

namespace App\Services\Curriculum;

use App\Models\Chapter;
use App\Models\Question;
use App\Services\StudyMaterialService;
use App\Http\Resources\StudyTaskMaterialResource;
use App\Models\StudyPlan;
use App\Models\Topic;
use Carbon\Carbon;

class StudyPlanFeasibilityService
{
    private const LEARN_MINUTES = 35;
    private const PRACTICE_MINUTES = 25;
    private const REVISION_MINUTES = 15;
    private const CAPACITY_FACTOR = 0.80;

    /**
     * Estimate whether the plan has enough usable study time to cover its
     * selected curriculum. This is an estimate, not a guarantee of mastery.
     */
    public function assess(StudyPlan $plan): array
    {
        $plan->loadMissing([
            'targets',
            'availabilities',
            'student',
            'tasks.target.course',
            'tasks.target.chapter',
            'tasks.target.topic',
            'tasks.target.subTopic',
        ]);
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $now = Carbon::now($timezone);
        $today = $now->copy()->startOfDay();
        $examDate = $plan->exam_date
            ? Carbon::parse($plan->exam_date->format('Y-m-d'), $timezone)->startOfDay()
            : $today->copy()->addDays(30);
        $lastStudyDay = $examDate->copy()->subDay();

        $units = [];
        foreach ($plan->targets as $target) {
            if ($target->target_type === 'topic' && $target->topic_id) {
                $units['topic:' . $target->topic_id] = true;
            } elseif ($target->target_type === 'sub_topic' && $target->sub_topic_id) {
                $units['sub_topic:' . $target->sub_topic_id] = true;
            } elseif ($target->target_type === 'chapter' && $target->chapter_id) {
                $topicIds = Topic::where('chapter_id', $target->chapter_id)
                    ->where('is_active', true)->pluck('id');
                if ($topicIds->isNotEmpty()) {
                    foreach ($topicIds as $id) $units['topic:' . $id] = true;
                } else {
                    $units['chapter:' . $target->chapter_id] = true;
                }
            } elseif ($target->target_type === 'course' && $target->course_id) {
                $chapterIds = Chapter::where('course_id', $target->course_id)
                    ->where('is_active', true)->pluck('id');
                $topicIds = $chapterIds->isEmpty()
                    ? collect()
                    : Topic::whereIn('chapter_id', $chapterIds)->where('is_active', true)->pluck('id');
                if ($topicIds->isNotEmpty()) {
                    foreach ($topicIds as $id) $units['topic:' . $id] = true;
                } elseif ($chapterIds->isNotEmpty()) {
                    foreach ($chapterIds as $id) $units['chapter:' . $id] = true;
                } else {
                    $units['course:' . $target->course_id] = true;
                }
            }
        }

        $unitCount = count($units);
        $requiredMinutes = $unitCount * (
            self::LEARN_MINUTES + self::PRACTICE_MINUTES + self::REVISION_MINUTES
        );

        $availableMinutes = 0;
        if ($lastStudyDay->gte($today)) {
            $date = $today->copy();
            while ($date->lte($lastStudyDay)) {
                $intervals = [];
                foreach ($plan->availabilities as $availability) {
                    if ((int) $availability->day_of_week !== $date->dayOfWeek) continue;
                    $start = Carbon::parse($date->toDateString() . ' ' . $availability->start_time, $timezone);
                    $end = Carbon::parse($date->toDateString() . ' ' . $availability->end_time, $timezone);
                    if ($date->isSameDay($now)) {
                        if ($end->lte($now)) continue;
                        if ($start->lt($now)) $start = $now->copy();
                    }
                    if ($end->gt($start)) $intervals[] = [$start, $end];
                }

                // Merge overlapping availability windows so duplicated or
                // overlapping entries never inflate the student's capacity.
                usort($intervals, fn ($a, $b) => $a[0]->getTimestamp() <=> $b[0]->getTimestamp());
                $mergedStart = null;
                $mergedEnd = null;
                foreach ($intervals as [$start, $end]) {
                    if ($mergedStart === null) {
                        $mergedStart = $start;
                        $mergedEnd = $end;
                        continue;
                    }
                    if ($start->lte($mergedEnd)) {
                        if ($end->gt($mergedEnd)) $mergedEnd = $end;
                        continue;
                    }
                    $availableMinutes += $mergedStart->diffInMinutes($mergedEnd);
                    $mergedStart = $start;
                    $mergedEnd = $end;
                }
                if ($mergedStart !== null) {
                    $availableMinutes += $mergedStart->diffInMinutes($mergedEnd);
                }

                $date->addDay();
            }
        }

        $usableMinutes = (int) floor($availableMinutes * self::CAPACITY_FACTOR);
        $ratio = $requiredMinutes > 0
            ? round($usableMinutes / $requiredMinutes, 2)
            : 0;

        if ($unitCount === 0) {
            $status = 'needs_review';
            $message = 'The selected curriculum could not be estimated. Review the plan targets before relying on this schedule.';
        } elseif ($usableMinutes >= $requiredMinutes * 1.25) {
            $status = 'comfortable';
            $message = 'There is a healthy time buffer for learning, practice, and revision.';
        } elseif ($usableMinutes >= $requiredMinutes) {
            $status = 'tight';
            $message = 'The plan fits, but there is limited room for missed sessions or difficult topics.';
        } elseif ($usableMinutes >= $requiredMinutes * 0.80) {
            $status = 'at_risk';
            $message = 'The available time is below the estimated workload. Consider adding study sessions or reducing scope.';
        } else {
            $status = 'insufficient';
            $message = 'There is not enough usable study time for the estimated workload.';
        }

        return [
            'status' => $status,
            'message' => $message,
            'assumptions' => [
                'learn_minutes_per_unit' => self::LEARN_MINUTES,
                'practice_minutes_per_unit' => self::PRACTICE_MINUTES,
                'revision_minutes_per_unit' => self::REVISION_MINUTES,
                'capacity_buffer_percent' => 20,
                'timezone' => $timezone,
            ],
            'curriculum_units_estimated' => $unitCount,
            'required_minutes_estimated' => $requiredMinutes,
            'available_minutes' => $availableMinutes,
            'usable_minutes_after_buffer' => $usableMinutes,
            'capacity_ratio' => $ratio,
            'exam_date' => $plan->exam_date?->format('Y-m-d'),
            'last_study_date' => $lastStudyDay->toDateString(),
            'recommendation' => $status === 'insufficient' || $status === 'at_risk'
                ? 'Increase weekly availability, start earlier, or narrow the selected curriculum.'
                : 'Keep the schedule and review actual progress weekly.',
            'content_readiness' => $this->assessContentReadiness($plan),
        ];
    }

    /**
     * Check whether the actual generated curriculum tasks have usable materials
     * and eligible questions. This is a content inventory, not a mastery score.
     */
    private function assessContentReadiness(StudyPlan $plan): array
    {
        $tasks = $plan->tasks
            ->filter(fn ($task) => $task->target !== null)
            ->unique('study_plan_target_id')
            ->values();

        if ($tasks->isEmpty()) {
            return [
                'status' => 'not_assessed',
                'message' => 'No generated curriculum tasks are available to assess yet.',
                'targets_assessed' => 0,
                'learn_ready_count' => 0,
                'practice_ready_count' => 0,
                'both_ready_count' => 0,
                'no_materials_count' => 0,
                'no_questions_count' => 0,
                'no_content_count' => 0,
                'gaps' => [],
            ];
        }

        $materialService = app(StudyMaterialService::class);
        $request = app('request');
        $details = $tasks->map(function ($task) use ($materialService, $request, $plan) {
            $target = $task->target;
            $materials = $materialService->getRecommendedMaterials($target, 10, $plan->student);
            $usableMaterials = $materials->filter(function ($material) use ($request) {
                $payload = (new StudyTaskMaterialResource($material))->resolve($request);
                return !empty($payload['open_url']);
            })->count();

            $questions = $this->eligibleQuestionsForTarget($target)->count();
            $learnAvailable = $usableMaterials > 0;
            $practiceAvailable = $questions > 0;

            $name = $target->subTopic?->name
                ?? $target->topic?->topic_name
                ?? $target->chapter?->name
                ?? $target->course?->name
                ?? 'Curriculum unit';

            return [
                'target_id' => (int) $target->id,
                'target_type' => $target->target_type,
                'name' => $name,
                'usable_materials_count' => $usableMaterials,
                'approved_practice_questions_count' => $questions,
                'learn_available' => $learnAvailable,
                'practice_available' => $practiceAvailable,
            ];
        });

        $learnReady = $details->where('learn_available', true)->count();
        $practiceReady = $details->where('practice_available', true)->count();
        $bothReady = $details->filter(fn ($item) => $item['learn_available'] && $item['practice_available'])->count();
        $noMaterials = $details->where('learn_available', false)->count();
        $noQuestions = $details->where('practice_available', false)->count();
        $noContent = $details->filter(fn ($item) => !$item['learn_available'] && !$item['practice_available'])->count();
        $targetCount = $details->count();

        $status = $noContent === 0 && $noMaterials === 0 && $noQuestions === 0
            ? 'ready'
            : ($bothReady === 0 ? 'needs_attention' : 'partial');

        return [
            'status' => $status,
            'message' => $status === 'ready'
                ? 'Every generated curriculum target has usable learning material and approved practice questions.'
                : 'Some curriculum targets are missing learning materials, approved practice questions, or both. These gaps do not remove the topics from your Exit Exam coverage.',
            'targets_assessed' => $targetCount,
            'learn_ready_count' => $learnReady,
            'practice_ready_count' => $practiceReady,
            'both_ready_count' => $bothReady,
            'no_materials_count' => $noMaterials,
            'no_questions_count' => $noQuestions,
            'no_content_count' => $noContent,
            'gaps' => $details->filter(fn ($item) => !$item['learn_available'] || !$item['practice_available'])
                ->values()
                ->all(),
        ];
    }

    /**
     * Match the exact single-answer question eligibility and target hierarchy
     * used by StudyQuizController so the readiness count cannot overstate quiz
     * availability.
     */
    private function eligibleQuestionsForTarget($target)
    {
        $query = Question::query()
            ->where('approved', true)
            ->whereNull('deleted_at')
            ->where(function ($questions) {
                $questions->whereNull('question_type')
                    ->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
            })
            ->where(function ($questions) {
                $questions->whereNull('visualization_type')
                    ->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
            })
            ->whereRaw('(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id) >= 2')
            ->whereRaw('(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id AND question_options.is_correct = 1) = 1');

        if ($target->sub_topic_id) {
            $query->where('sub_topic_id', $target->sub_topic_id);
        } elseif ($target->topic_id) {
            $query->where(function ($questions) use ($target) {
                $questions->where('topic_id', $target->topic_id)
                    ->orWhereHas('subTopic', fn ($subTopics) => $subTopics->where('topic_id', $target->topic_id));
            });
        } elseif ($target->chapter_id) {
            $query->where(function ($questions) use ($target) {
                $questions->whereHas('topic', fn ($topics) => $topics->where('chapter_id', $target->chapter_id))
                    ->orWhereHas('subTopic.topic', fn ($topics) => $topics->where('chapter_id', $target->chapter_id));
            });
        } elseif ($target->course_id) {
            $query->where(function ($questions) use ($target) {
                $questions->whereHas('topic.chapter', fn ($chapters) => $chapters->where('course_id', $target->course_id))
                    ->orWhereHas('subTopic.topic.chapter', fn ($chapters) => $chapters->where('course_id', $target->course_id));
            });
        }

        return $query;
    }
}
