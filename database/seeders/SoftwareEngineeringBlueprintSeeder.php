<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class SoftwareEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Software Engineering')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Software Engineering Curriculum Committee']);
        $themes = [
            'Problem Analysis & Programming' => ['share' => 50, 'courses' => [['code' => 'SEng1001', 'weight' => 8], ['code' => 'SEng1002', 'weight' => 4], ['code' => 'SEng1003', 'weight' => 3], ['code' => 'SEng1004', 'weight' => 6], ['code' => 'SEng1005', 'weight' => 3], ['code' => 'SEng1006', 'weight' => 4], ['code' => 'SEng1007', 'weight' => 4]]],
            'Software Requirement, Design & Architecture' => ['share' => 15.63, 'courses' => [['code' => 'SEng2001', 'weight' => 4], ['code' => 'SEng2002', 'weight' => 3], ['code' => 'SEng2003', 'weight' => 3]]],
            'Software Project Management, Maintenance & Quality Assurance' => ['share' => 14.06, 'courses' => [['code' => 'SEng3001', 'weight' => 3], ['code' => 'SEng3002', 'weight' => 3], ['code' => 'SEng3003', 'weight' => 3]]],
            'Networking & Software Security' => ['share' => 10.94, 'courses' => [['code' => 'SEng4001', 'weight' => 4], ['code' => 'SEng4002', 'weight' => 3]]],
            'AI and Related Areas' => ['share' => 9.38, 'courses' => [['code' => 'SEng5001', 'weight' => 3], ['code' => 'SEng5002', 'weight' => 3]]],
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
