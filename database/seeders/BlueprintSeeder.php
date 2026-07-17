<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use Illuminate\Database\Seeder;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Blueprints...');

        $departments = Department::with('courses')->get();
        if ($departments->isEmpty()) {
            $this->command->warn('No departments found. Skipping BlueprintSeeder.');
            return;
        }

        foreach ($departments as $dept) {
            $courses = $dept->courses;
            if ($courses->isEmpty()) {
                $this->command->warn("  [{$dept->name}] No courses found. Skipping.");
                continue;
            }

            $blueprint = Blueprint::updateOrCreate(
                ['department_id' => $dept->id],
                [
                    'academic_year_ec' => '2018 E.C.',
                    'published_date' => 'January, 2026',
                    'compiled_by' => 'Department Curriculum Committee',
                ]
            );

            $theme1 = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => 'Core Knowledge'],
                ['theme_share_percentage' => 60]
            );

            $theme2 = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => 'Applied Skills'],
                ['theme_share_percentage' => 40]
            );

            $halfCount = (int) ceil($courses->count() / 2);
            $coreCourses = $courses->take($halfCount);
            $appliedCourses = $courses->skip($halfCount);

            $this->distributeCourses($coreCourses, $theme1->id, 60);
            $this->distributeCourses($appliedCourses, $theme2->id, 40);

            $this->command->info("  [{$dept->name}] Blueprint seeded with " . $courses->count() . " courses across 2 themes");
        }

        $this->command->info('Blueprints seeded successfully.');
    }

    private function distributeCourses($courses, int $themeId, float $totalWeight): void
    {
        if ($courses->isEmpty()) return;

        $weightPerCourse = round($totalWeight / $courses->count(), 2);

        foreach ($courses as $course) {
            $bc = BlueprintCourse::updateOrCreate(
                ['blueprint_theme_id' => $themeId, 'course_id' => $course->id],
                ['weight_percentage' => $weightPerCourse]
            );

            $cognitive = rand(10, 25);
            $attitude = rand(5, 10);
            $psychomotor = rand(3, 8);

            BlueprintItemDistribution::updateOrCreate(
                ['blueprint_course_id' => $bc->id],
                [
                    'cognitive_items' => $cognitive,
                    'attitude_items' => $attitude,
                    'psychomotor_items' => $psychomotor,
                    'total_items' => $cognitive + $attitude + $psychomotor,
                ]
            );
        }
    }
}
