<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class PublicAdminBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Public Administration')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Public Administration Curriculum Committee']);
        $themes = [
            'Fundamentals of Public Administration & Development Management' => ['share' => 30, 'courses' => [['code' => 'PADM1001', 'weight' => 8], ['code' => 'PADM1002', 'weight' => 8], ['code' => 'PADM1003', 'weight' => 7], ['code' => 'PADM1004', 'weight' => 7]]],
            'Administrative Policy Formulation & Legal Framework' => ['share' => 20, 'courses' => [['code' => 'PADM2001', 'weight' => 5], ['code' => 'PADM2002', 'weight' => 7], ['code' => 'PADM2003', 'weight' => 8]]],
            'Public Service Operations & Administration' => ['share' => 42, 'courses' => [['code' => 'PADM3001', 'weight' => 5], ['code' => 'PADM3002', 'weight' => 7], ['code' => 'PADM3003', 'weight' => 7], ['code' => 'PADM3004', 'weight' => 7], ['code' => 'PADM3005', 'weight' => 7], ['code' => 'PADM3006', 'weight' => 8]]],
            'Behavioral Management Skill' => ['share' => 8, 'courses' => [['code' => 'PADM4001', 'weight' => 8]]],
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
