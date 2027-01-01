<?php

namespace App\Services\Curriculum;

use App\Models\Chapter;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\Topic;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StudyPlanTaskGeneratorService
{
    /**
     * Generate tasks for a study plan.
     * Distributes study units evenly across all available slots from today to exam_date.
     */
    public function generate(StudyPlan $studyPlan): Collection
    {
        $plan = $studyPlan->load(['targets.course', 'targets.chapter', 'targets.topic', 'availabilities']);

        $availabilities = $plan->availabilities;
        $targets        = $plan->targets;

        if ($availabilities->isEmpty() || $targets->isEmpty()) {
            return collect();
        }

        // Build all available slots (date + time window) from today to exam_date
        $slots = $this->buildSlots($plan);

        if ($slots->isEmpty()) {
            return collect();
        }

        // Expand each target into atomic study units
        $units = $this->expandTargets($targets);

        if ($units->isEmpty()) {
            return collect();
        }

        // Distribute units across slots using round-robin
        $taskRows = $this->distributeUnitsToSlots($units, $slots, $plan->id);

        // Bulk insert tasks
        StudyPlanTask::insert($taskRows);

        return StudyPlanTask::where('study_plan_id', $plan->id)
            ->orderBy('scheduled_date')
            ->orderBy('start_time')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Delete all pending tasks for the plan and regenerate.
     */
    public function regenerate(StudyPlan $studyPlan): Collection
    {
        StudyPlanTask::where('study_plan_id', $studyPlan->id)
            ->where('status', 'pending')
            ->delete();

        return $this->generate($studyPlan);
    }

    /**
     * Build a flat list of available [date, start_time, end_time, day_of_week] slots
     * from today until exam_date (or 30 days if no exam_date).
     */
    private function buildSlots(StudyPlan $plan): Collection
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $availabilities = $plan->availabilities->groupBy('day_of_week');
        $start = Carbon::now($timezone)->startOfDay();
        $end = $plan->exam_date
            ? Carbon::parse($plan->exam_date->format('Y-m-d'), $timezone)->subDay()->startOfDay()
            : $start->copy()->addDays(30);

        if ($end->lt($start)) {
            return collect();
        }

        $slots = collect();
        $date = $start->copy();
        $now = Carbon::now($timezone);

        while ($date->lte($end)) {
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

                    if ($slotEnd->lte($slotStart)) {
                        continue;
                    }

                    $slots->push([
                        'date' => $date->toDateString(),
                        'start_time' => $slotStart->format('H:i:s'),
                        'end_time' => $slotEnd->format('H:i:s'),
                    ]);
                }
            }

            $date->addDay();
        }

        return $slots;
    }

    /**
     * Expand each target into atomic study units with a label and the target id.
     *
     * Hierarchy expansion:
     *  course    → one unit per chapter in the course
     *  chapter   → one unit per topic in the chapter
     *  topic     → one unit (the topic itself)
     *  sub_topic → one unit (treated as a topic, referenced by sub_topic_id)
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
                            // Fallback: one unit for the whole course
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

                case 'sub_topic':
                    // sub_topic_id references topics table per existing convention
                    $refId = $target->sub_topic_id;
                    if ($refId) {
                        $topic = Topic::find($refId);
                        if ($topic) {
                            $units->push([
                                'target_id'   => $target->id,
                                'title'       => 'Study ' . $topic->topic_name,
                                'description' => 'Focus on sub-topic: ' . $topic->topic_name,
                            ]);
                        }
                    }
                    break;
            }
        }

        return $units;
    }

    /**
     * Distribute study units across slots using round-robin assignment.
     *
     * - If more slots than units: units cycle (same unit appears on multiple days).
     * - If more units than slots: multiple units are packed into a single slot,
     *   each sharing the same time window (order differentiates them within the slot).
     */
    private function distributeUnitsToSlots(Collection $units, Collection $slots, int $studyPlanId): array
    {
        $unitList = $units->values()->all();
        $slotCount = $slots->count();
        if ($slotCount === 0 || empty($unitList)) {
            return [];
        }

        // Round-robin keeps units distributed across the calendar, but each
        // task receives its own sequential part of the availability window.
        // This prevents several tasks from appearing at the exact same time.
        $unitsBySlot = array_fill(0, $slotCount, []);
        foreach ($unitList as $index => $unit) {
            $unitsBySlot[$index % $slotCount][] = $unit;
        }

        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $now = Carbon::now($timezone)->toDateTimeString();
        $rows = [];

        foreach ($slots as $slotIndex => $slot) {
            $slotUnits = $unitsBySlot[$slotIndex] ?? [];
            $count = count($slotUnits);
            if ($count === 0) {
                continue;
            }

            $slotStart = Carbon::parse($slot['date'] . ' ' . $slot['start_time'], $timezone);
            $slotEnd = Carbon::parse($slot['date'] . ' ' . $slot['end_time'], $timezone);
            $availableSeconds = $slotStart->diffInSeconds($slotEnd);
            if ($availableSeconds <= 0) {
                continue;
            }

            foreach ($slotUnits as $unitIndex => $unit) {
                $startOffset = (int) floor(($availableSeconds * $unitIndex) / $count);
                $endOffset = (int) floor(($availableSeconds * ($unitIndex + 1)) / $count);
                if ($endOffset <= $startOffset) {
                    continue;
                }

                $taskStart = $slotStart->copy()->addSeconds($startOffset);
                $taskEnd = $slotStart->copy()->addSeconds($endOffset);
                $rows[] = [
                    'study_plan_id' => $studyPlanId,
                    'study_plan_target_id' => $unit['target_id'],
                    'title' => $unit['title'],
                    'description' => $unit['description'],
                    'scheduled_date' => $slot['date'],
                    'start_time' => $taskStart->format('H:i:s'),
                    'end_time' => $taskEnd->format('H:i:s'),
                    'planned_minutes' => max(1, (int) ceil(($endOffset - $startOffset) / 60)),
                    'status' => 'pending',
                    'sort_order' => $unitIndex + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        return $rows;
    }
}
