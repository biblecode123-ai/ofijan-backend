<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class ITBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Information Technology')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'IT Curriculum Committee']);
        $themes = [
            'Software Engineering & Application Development' => ['share' => 27, 'courses' => [['code' => 'IT1001', 'weight' => 9], ['code' => 'IT1002', 'weight' => 9], ['code' => 'IT1003', 'weight' => 9]]],
            'Computer Networking & Security' => ['share' => 25, 'courses' => [['code' => 'IT2001', 'weight' => 9], ['code' => 'IT2002', 'weight' => 9], ['code' => 'IT2003', 'weight' => 7]]],
            'Database Systems & Information Management' => ['share' => 18, 'courses' => [['code' => 'IT3001', 'weight' => 9], ['code' => 'IT3002', 'weight' => 9]]],
            'Systems & Network Administration' => ['share' => 16, 'courses' => [['code' => 'IT4001', 'weight' => 9], ['code' => 'IT4002', 'weight' => 7]]],
            'IT Management, Ethics & Emerging Technologies' => ['share' => 14, 'courses' => [['code' => 'IT5001', 'weight' => 7], ['code' => 'IT5002', 'weight' => 7]]],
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
