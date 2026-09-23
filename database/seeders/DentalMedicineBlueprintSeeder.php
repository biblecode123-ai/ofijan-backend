<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DentalMedicineBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::where('name', 'Dental Medicine')->first();
        $blueprint = Blueprint::updateOrCreate(['department_id' => $dept->id], ['academic_year_ec' => '2018 E.C.', 'published_date' => 'September, 2026', 'compiled_by' => 'Dental Medicine Curriculum Committee']);
        $themes = [
            'Restorative Dentistry & Endodontics' => ['share' => 25, 'courses' => [['code' => 'DMD1001', 'weight' => 13], ['code' => 'DMD1002', 'weight' => 12]]],
            'Oral & Maxillofacial Surgery & Radiology' => ['share' => 20, 'courses' => [['code' => 'DMD2001', 'weight' => 14], ['code' => 'DMD2002', 'weight' => 6]]],
            'Prosthodontics (Fixed & Removable)' => ['share' => 18, 'courses' => [['code' => 'DMD3001', 'weight' => 10], ['code' => 'DMD3002', 'weight' => 8]]],
            'Periodontics & Preventive Dentistry' => ['share' => 15, 'courses' => [['code' => 'DMD4001', 'weight' => 9], ['code' => 'DMD4002', 'weight' => 6]]],
            'Pediatric Dentistry & Orthodontics' => ['share' => 12, 'courses' => [['code' => 'DMD5001', 'weight' => 6], ['code' => 'DMD5002', 'weight' => 6]]],
            'Oral Medicine, Oral Pathology & Diagnosis' => ['share' => 10, 'courses' => [['code' => 'DMD6001', 'weight' => 5], ['code' => 'DMD6002', 'weight' => 5]]],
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
