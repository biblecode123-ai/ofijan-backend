<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Department;
use App\Models\Course;
use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use Illuminate\Database\Seeder;

class AgribusinessBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Agribusiness & Value Chain Management')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Agribusiness Curriculum Committee']);

        $themesData = [
            'Value Chain & Logistics Management' => ['share' => 27, 'courses' => [
                'Value Chain Analysis and Development' => ['code' => 'AGVC1001', 'weight' => 8, 'questions' => 8],
                'Logistics in Agribusiness Value Chain' => ['code' => 'AGVC1002', 'weight' => 7, 'questions' => 7],
                'Crop Value Chain Management' => ['code' => 'AGVC1003', 'weight' => 6, 'questions' => 6],
                'Livestock Value Chain Management' => ['code' => 'AGVC1004', 'weight' => 6, 'questions' => 6],
            ]],
            'Agribusiness Economics & Finance' => ['share' => 39, 'courses' => [
                'Introduction to Agribusiness Management' => ['code' => 'AGVC2001', 'weight' => 7, 'questions' => 7],
                'Farm Management' => ['code' => 'AGVC2002', 'weight' => 7, 'questions' => 7],
                'Agricultural Marketing' => ['code' => 'AGVC2003', 'weight' => 7, 'questions' => 7],
                'Agricultural Credit and Finance' => ['code' => 'AGVC2004', 'weight' => 6, 'questions' => 6],
                'Microeconomics' => ['code' => 'AGVC2005', 'weight' => 6, 'questions' => 6],
                'Financial Management' => ['code' => 'AGVC2006', 'weight' => 6, 'questions' => 6],
            ]],
            'Policy, Quantitative Methods & Strategy' => ['share' => 34, 'courses' => [
                'Agribusiness Policy and Strategy' => ['code' => 'AGVC3001', 'weight' => 7, 'questions' => 7],
                'Project Planning and Analysis' => ['code' => 'AGVC3002', 'weight' => 7, 'questions' => 7],
                'Operations Research in Agribusiness' => ['code' => 'AGVC3003', 'weight' => 7, 'questions' => 7],
                'Research Methods in Agribusiness & VC' => ['code' => 'AGVC3004', 'weight' => 6, 'questions' => 6],
                'Econometrics' => ['code' => 'AGVC3005', 'weight' => 7, 'questions' => 7],
            ]],
        ];

        foreach ($themesData as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(['blueprint_id' => $blueprint->id, 'name' => $themeName], ['theme_share_percentage' => $themeInfo['share']]);
            foreach ($themeInfo['courses'] as $courseName => $info) {
                $course = Course::where('code', $info['code'])->first();
                $bc = BlueprintCourse::updateOrCreate(['blueprint_theme_id' => $theme->id, 'course_id' => $course->id], ['weight_percentage' => $info['weight']]);
                BlueprintItemDistribution::updateOrCreate(['blueprint_course_id' => $bc->id], ['cognitive_items' => $info['questions'], 'total_items' => $info['questions']]);
            }
        }
    }
}
