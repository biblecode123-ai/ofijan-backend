<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class PublicHealthBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Public Health')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Public Health Curriculum Committee']);
        $themes = [
            'Epidemiology & Communicable/Non-Communicable Disease Control' => ['share' => 28, 'courses' => [['code' => 'PUBH1001', 'weight' => 11], ['code' => 'PUBH1002', 'weight' => 11], ['code' => 'PUBH1003', 'weight' => 6]]],
            'Reproductive, Maternal, Neonatal & Child Health (RMNCH)' => ['share' => 24, 'courses' => [['code' => 'PUBH2001', 'weight' => 9], ['code' => 'PUBH2002', 'weight' => 9], ['code' => 'PUBH2003', 'weight' => 6]]],
            'Health Service Management, Policy & Leadership' => ['share' => 17, 'courses' => [['code' => 'PUBH3001', 'weight' => 11], ['code' => 'PUBH3002', 'weight' => 6]]],
            'Environmental Health, Occupational Health & Safety' => ['share' => 17, 'courses' => [['code' => 'PUBH4001', 'weight' => 11], ['code' => 'PUBH4002', 'weight' => 6]]],
            'Health Promotion, Behavioral Sciences & Biostatistics' => ['share' => 14, 'courses' => [['code' => 'PUBH5001', 'weight' => 7], ['code' => 'PUBH5002', 'weight' => 7]]],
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
