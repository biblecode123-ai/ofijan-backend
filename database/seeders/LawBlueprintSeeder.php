<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class LawBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Law')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Law Curriculum Committee']);
        $themes = [
            'Private Law' => ['share' => 34, 'courses' => [['code' => 'Laws-2022', 'weight' => 4], ['code' => 'Laws-2021', 'weight' => 4], ['code' => 'Laws-2023', 'weight' => 9], ['code' => 'Laws-3032', 'weight' => 4], ['code' => 'Laws-2025', 'weight' => 6], ['code' => 'Laws-3036', 'weight' => 7]]],
            'Public Law' => ['share' => 34, 'courses' => [['code' => 'Laws-2015', 'weight' => 6], ['code' => 'Laws-3034', 'weight' => 9], ['code' => 'Laws-4022', 'weight' => 7], ['code' => 'Laws-3044', 'weight' => 7], ['code' => 'Laws-4024', 'weight' => 6]]],
            'Procedures & Skills' => ['share' => 17, 'courses' => [['code' => 'Laws-3041', 'weight' => 9], ['code' => 'Laws-3042', 'weight' => 4], ['code' => 'Laws-3043', 'weight' => 4]]],
            'Miscellaneous' => ['share' => 15, 'courses' => [['code' => 'Laws-4033', 'weight' => 6], ['code' => 'Laws-5022', 'weight' => 4], ['code' => 'Laws-2013', 'weight' => 4]]],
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
