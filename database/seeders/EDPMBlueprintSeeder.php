<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class EDPMBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Educational Planning & Management')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'EDPM Curriculum Committee']);
        $themes = [
            'Educational Organization & Management' => ['share' => 25, 'courses' => [['code' => 'EDPM1001', 'weight' => 8], ['code' => 'EDPM1002', 'weight' => 8], ['code' => 'EDPM1003', 'weight' => 9]]],
            'Educational Planning & Policy' => ['share' => 25, 'courses' => [['code' => 'EDPM2001', 'weight' => 9], ['code' => 'EDPM2002', 'weight' => 8], ['code' => 'EDPM2003', 'weight' => 8]]],
            'Educational Leadership & Supervision' => ['share' => 17, 'courses' => [['code' => 'EDPM3001', 'weight' => 9], ['code' => 'EDPM3002', 'weight' => 8]]],
            'Resource Management in Education' => ['share' => 17, 'courses' => [['code' => 'EDPM4001', 'weight' => 9], ['code' => 'EDPM4002', 'weight' => 8]]],
            'Research & Evaluation in Education' => ['share' => 16, 'courses' => [['code' => 'EDPM5001', 'weight' => 8], ['code' => 'EDPM5002', 'weight' => 8]]],
        ];
        foreach ($themes as $t => $info) {
            $theme = BlueprintTheme::updateOrCreate(['blueprint_id' => $blueprint->id, 'name' => $t], ['theme_share_percentage' => $info['share']]);
            foreach ($info['courses'] as $c) {
                $course = Course::where('code', $c['code'])->first();
                $bc = BlueprintCourse::updateOrCreate(['blueprint_theme_id' => $theme->id, 'course_id' => $course->id], ['weight_percentage' => $c['weight']]);
                BlueprintItemDistribution::updateOrCreate(['blueprint_course_id' => $bc->id], ['cognitive_items' => $c['weight'], 'total_items' => $c['weight']]);
            }
        }
    }
}
