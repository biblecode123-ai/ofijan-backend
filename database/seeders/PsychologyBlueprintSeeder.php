<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class PsychologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Psychology')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Psychology Curriculum Committee']);
        $themes = [
            'Fundamentals of Psychology and Lifespan Human Development' => ['share' => 32, 'courses' => [['code' => 'PSYC1001', 'weight' => 7], ['code' => 'PSYC1002', 'weight' => 9], ['code' => 'PSYC1003', 'weight' => 8], ['code' => 'PSYC1004', 'weight' => 8]]],
            'Psychology of Education and Psychological Assessment' => ['share' => 11, 'courses' => [['code' => 'PSYC2001', 'weight' => 5], ['code' => 'PSYC2002', 'weight' => 6]]],
            'Research and Statistical Methods and Project in Psychology' => ['share' => 15, 'courses' => [['code' => 'PSYC3001', 'weight' => 6], ['code' => 'PSYC3002', 'weight' => 9]]],
            'Social Psychology' => ['share' => 18, 'courses' => [['code' => 'PSYC4001', 'weight' => 10], ['code' => 'PSYC4002', 'weight' => 8]]],
            'Counseling, Health and Clinical Psychology' => ['share' => 24, 'courses' => [['code' => 'PSYC5001', 'weight' => 6], ['code' => 'PSYC5002', 'weight' => 8], ['code' => 'PSYC5003', 'weight' => 10]]],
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
