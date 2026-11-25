<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class PharmacyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Pharmacy')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Pharmacy Curriculum Committee']);
        $themes = [
            'Pharmacotherapy & Clinical Pharmacy' => ['share' => 33, 'courses' => [['code' => 'PHAR1001', 'weight' => 17], ['code' => 'PHAR1002', 'weight' => 10], ['code' => 'PHAR1003', 'weight' => 6]]],
            'Pharmaceutics & Pharmaceutical Technology' => ['share' => 23, 'courses' => [['code' => 'PHAR2001', 'weight' => 8], ['code' => 'PHAR2002', 'weight' => 8], ['code' => 'PHAR2003', 'weight' => 7]]],
            'Pharmacology & Toxicology' => ['share' => 19, 'courses' => [['code' => 'PHAR3001', 'weight' => 13], ['code' => 'PHAR3002', 'weight' => 6]]],
            'Pharmaceutical Chemistry & Analysis' => ['share' => 15, 'courses' => [['code' => 'PHAR4001', 'weight' => 9], ['code' => 'PHAR4002', 'weight' => 6]]],
            'Pharmacognosy & Health Supply Chain Management' => ['share' => 10, 'courses' => [['code' => 'PHAR5001', 'weight' => 6], ['code' => 'PHAR5002', 'weight' => 4]]],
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
