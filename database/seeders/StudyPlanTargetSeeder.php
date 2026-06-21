<?php

namespace Database\Seeders;

use App\Models\StudyPlan;
use App\Models\StudyPlanTarget;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\SubTopic;
use Illuminate\Database\Seeder;

class StudyPlanTargetSeeder extends Seeder
{
    public function run(): void
    {
        $studyPlans = StudyPlan::all();

        if ($studyPlans->isEmpty()) {
            $this->command->warn('No study plans found. Skipping StudyPlanTargetSeeder.');
            return;
        }

        // Get sample curriculum data
        $course = Course::first();
        $chapter = Chapter::first();
        $topic = Topic::first();
        $subTopic = SubTopic::first();

        foreach ($studyPlans as $studyPlan) {
            // Create different target types based on study plan purpose
            switch ($studyPlan->purpose) {
                case 'exit_exam':
                case 'entrance_exam':
                    // These typically use blueprint-based targets, but we'll create some manual ones
                    // Create multiple course targets for comprehensive coverage
                    if ($course) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'course',
                            'course_id' => $course->id,
                            'chapter_id' => null,
                            'topic_id' => null,
                            'sub_topic_id' => null,
                        ]);
                    }
                    // Add chapter targets for focused study
                    if ($chapter) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'chapter',
                            'course_id' => null,
                            'chapter_id' => $chapter->id,
                            'topic_id' => null,
                            'sub_topic_id' => null,
                        ]);
                    }
                    break;

                case 'mid_exam':
                    // Chapter-based targets with additional topic focus
                    if ($chapter) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'chapter',
                            'course_id' => null,
                            'chapter_id' => $chapter->id,
                            'topic_id' => null,
                            'sub_topic_id' => null,
                        ]);
                    }
                    if ($topic) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'topic',
                            'course_id' => null,
                            'chapter_id' => null,
                            'topic_id' => $topic->id,
                            'sub_topic_id' => null,
                        ]);
                    }
                    if ($subTopic) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'sub_topic',
                            'course_id' => null,
                            'chapter_id' => null,
                            'topic_id' => null,
                            'sub_topic_id' => $subTopic->id,
                        ]);
                    }
                    break;

                case 'final_exam':
                    // Course and chapter targets for comprehensive review
                    if ($course) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'course',
                            'course_id' => $course->id,
                            'chapter_id' => null,
                            'topic_id' => null,
                            'sub_topic_id' => null,
                        ]);
                    }
                    if ($chapter) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'chapter',
                            'course_id' => null,
                            'chapter_id' => $chapter->id,
                            'topic_id' => null,
                            'sub_topic_id' => null,
                        ]);
                    }
                    if ($topic) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'topic',
                            'course_id' => null,
                            'chapter_id' => null,
                            'topic_id' => $topic->id,
                            'sub_topic_id' => null,
                        ]);
                    }
                    break;

                case 'other':
                    // Topic and sub-topic targets for specific focus areas
                    if ($topic) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'topic',
                            'course_id' => null,
                            'chapter_id' => null,
                            'topic_id' => $topic->id,
                            'sub_topic_id' => null,
                        ]);
                    }
                    if ($subTopic) {
                        StudyPlanTarget::create([
                            'study_plan_id' => $studyPlan->id,
                            'target_type' => 'sub_topic',
                            'course_id' => null,
                            'chapter_id' => null,
                            'topic_id' => null,
                            'sub_topic_id' => $subTopic->id,
                        ]);
                    }
                    break;
            }
        }

        $this->command->info('Study plan targets seeded successfully.');
    }
}
