<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class MarketingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Marketing Management')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Marketing Curriculum Committee']);
        $themes = [
            'Strategic Marketing & Brand Management' => ['share' => 26, 'courses' => [['code' => 'MKTG-101', 'weight' => 10], ['code' => 'MKTG-102', 'weight' => 9], ['code' => 'MKTG-103', 'weight' => 7]]],
            'Consumer Behavior & Marketing Communications' => ['share' => 21, 'courses' => [['code' => 'MKTG-104', 'weight' => 7], ['code' => 'MKTG-105', 'weight' => 7], ['code' => 'MKTG-106', 'weight' => 7]]],
            'Marketing Research & Business Analytics' => ['share' => 19, 'courses' => [['code' => 'MKTG-107', 'weight' => 10], ['code' => 'MKTG-108', 'weight' => 9]]],
            'Digital Marketing, E-Commerce & Distribution' => ['share' => 19, 'courses' => [['code' => 'MKTG-109', 'weight' => 10], ['code' => 'MKTG-110', 'weight' => 9]]],
            'Services Marketing & Sales Management' => ['share' => 15, 'courses' => [['code' => 'MKTG-111', 'weight' => 8], ['code' => 'MKTG-112', 'weight' => 7]]],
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
