<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class ComputerScienceBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Computer Science')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Computer Science Curriculum Committee']);
        $themes = [
            'System Development' => ['share' => 27, 'courses' => [['code' => 'CoSc1001', 'weight' => 6], ['code' => 'CoSc1002', 'weight' => 9], ['code' => 'CoSc1003', 'weight' => 6], ['code' => 'CoSc1004', 'weight' => 6]]],
            'Programming & Algorithms' => ['share' => 25, 'courses' => [['code' => 'CoSc2001', 'weight' => 6], ['code' => 'CoSc2002', 'weight' => 6], ['code' => 'CoSc2003', 'weight' => 6], ['code' => 'CoSc2004', 'weight' => 7]]],
            'Networking & Security' => ['share' => 18, 'courses' => [['code' => 'CoSc3001', 'weight' => 6], ['code' => 'CoSc3002', 'weight' => 6], ['code' => 'CoSc3003', 'weight' => 6]]],
            'Intelligent Systems' => ['share' => 6, 'courses' => [['code' => 'CoSc4001', 'weight' => 6]]],
            'Architecture & OS' => ['share' => 12, 'courses' => [['code' => 'CoSc5001', 'weight' => 6], ['code' => 'CoSc5002', 'weight' => 6]]],
            'Compiler & Complexity' => ['share' => 12, 'courses' => [['code' => 'CoSc6001', 'weight' => 6], ['code' => 'CoSc6002', 'weight' => 6]]],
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
