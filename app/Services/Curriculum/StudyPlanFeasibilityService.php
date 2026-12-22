<?php

namespace App\Services\Curriculum;

use App\Models\Chapter;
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
        $plan->loadMissing(['targets', 'availabilities']);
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
        ];
    }
}
