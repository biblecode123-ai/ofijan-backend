<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class NursingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Nursing')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Nursing Curriculum Committee']);
        $themes = [
            'Adult Health Nursing' => ['share' => 30, 'courses' => [['code' => 'NURS1001', 'weight' => 11], ['code' => 'NURS1002', 'weight' => 11], ['code' => 'NURS1003', 'weight' => 8]]],
            'Maternal & Reproductive Health Nursing' => ['share' => 22, 'courses' => [['code' => 'NURS2001', 'weight' => 13], ['code' => 'NURS2002', 'weight' => 9]]],
            'Pediatric & Child Health Nursing' => ['share' => 17, 'courses' => [['code' => 'NURS3001', 'weight' => 11], ['code' => 'NURS3002', 'weight' => 6]]],
            'Community Health Nursing & Epidemiology' => ['share' => 17, 'courses' => [['code' => 'NURS4001', 'weight' => 11], ['code' => 'NURS4002', 'weight' => 6]]],
            'Mental Health, Nursing Leadership & Ethics' => ['share' => 14, 'courses' => [['code' => 'NURS5001', 'weight' => 7], ['code' => 'NURS5002', 'weight' => 4], ['code' => 'NURS5003', 'weight' => 3]]],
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
