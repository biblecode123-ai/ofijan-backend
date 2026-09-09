<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class EconomicsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Economics')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Economics Curriculum Committee']);
        $themes = [
            'Basic Microeconomics' => ['share' => 23.07, 'courses' => [['code' => 'Econ2021', 'weight' => 7], ['code' => 'Econ2022', 'weight' => 8], ['code' => 'Econ4132', 'weight' => 8]]],
            'Basic Macroeconomics' => ['share' => 53.83, 'courses' => [['code' => 'Econ2031', 'weight' => 7], ['code' => 'Econ2032', 'weight' => 8], ['code' => 'Econ3071', 'weight' => 7], ['code' => 'Econ3072', 'weight' => 7], ['code' => 'Econ3081', 'weight' => 8], ['code' => 'Econ3082', 'weight' => 8], ['code' => 'Econ4121', 'weight' => 9]]],
            'Quantitative Methods in Economics with Application' => ['share' => 23.07, 'courses' => [['code' => 'Econ3051', 'weight' => 7], ['code' => 'Econ3061', 'weight' => 8], ['code' => 'Econ3062', 'weight' => 8]]],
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
