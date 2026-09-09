<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class ManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Management')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Management Curriculum Committee']);
        $themes = [
            'Fundamentals of Management and Marketing' => ['share' => 22, 'courses' => [['code' => 'MGMT1001', 'weight' => 8], ['code' => 'MGMT1002', 'weight' => 7], ['code' => 'MGMT1003', 'weight' => 7]]],
            'Human Resource and Organizational Behaviour' => ['share' => 21, 'courses' => [['code' => 'MGMT2001', 'weight' => 8], ['code' => 'MGMT2002', 'weight' => 7], ['code' => 'MGMT2003', 'weight' => 6]]],
            'Innovation, Strategy and Project Management' => ['share' => 22, 'courses' => [['code' => 'MGMT3001', 'weight' => 6], ['code' => 'MGMT3002', 'weight' => 4], ['code' => 'MGMT3003', 'weight' => 6], ['code' => 'MGMT3004', 'weight' => 6]]],
            'Managerial Statistics and Business Research' => ['share' => 15, 'courses' => [['code' => 'MGMT4001', 'weight' => 7], ['code' => 'MGMT4002', 'weight' => 4], ['code' => 'MGMT4003', 'weight' => 4]]],
            'Management Science and Financial Management' => ['share' => 20, 'courses' => [['code' => 'MGMT5001', 'weight' => 8], ['code' => 'MGMT5002', 'weight' => 5], ['code' => 'MGMT5003', 'weight' => 7]]],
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
