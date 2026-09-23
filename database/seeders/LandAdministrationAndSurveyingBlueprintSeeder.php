<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandAdministrationAndSurveyingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Land Administration and Surveying Exit Exam Blueprint...');

        $deptName = 'Land Administration and Surveying';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Land Administration and Surveying',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created department ' . $deptName . ' (id ' . $deptId . ').');
        } else {
            $deptId = $dept->id;
        }

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $deptId],
            [
                'name' => 'Land Administration and Surveying National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Asmamaw Tenko, Asrat Jorge, Frew Fentahun, Fentahun Bezie, Muhammed Siraj',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Surveying for Land Administration' => [
                'share' => 20.75,
                'courses' => [
                    'Basic Surveying' => ['code' => 'LAS-101', 'weight' => 0.36, 'general_objective' => 'Understand the concepts of surveying and methods of different measurements in surveying.'],
                    'Geodetic Surveying' => ['code' => 'LAS-102', 'weight' => 0.27, 'general_objective' => 'Know the techniques of control network establishment and its computation.'],
                    'Satellite Positioning System' => ['code' => 'LAS-103', 'weight' => 0.36, 'general_objective' => 'Understand Global Navigation Satellite Systems; create control network by applying Global Navigation Satellite Systems and adjust it.'],
                ],
            ],
            'Land Information System' => [
                'share' => 30.19,
                'courses' => [
                    'Remote Sensing' => ['code' => 'LAS-104', 'weight' => 0.19, 'general_objective' => 'Understand the concept of remote sensing and digital image processing; analyze satellite imagery to extract relevant information for land administration.'],
                    'Photogrammetry' => ['code' => 'LAS-105', 'weight' => 0.19, 'general_objective' => 'Understand the concept of photogrammetry and its products; operate the state-of-the-art techniques of aerial triangulation for land administration.'],
                    'Geographic Information Systems' => ['code' => 'LAS-106', 'weight' => 0.31, 'general_objective' => 'Understand the principles and applications of GIS for different sectors; apply the different techniques of spatial data capturing, spatial data analysis, queries, visualization and map making.'],
                    'Cadastral Survey and Land Registration' => ['code' => 'LAS-107', 'weight' => 0.31, 'general_objective' => 'Understand the basic principles and approaches of cadastral surveying system; develop modernized rural and urban land registration system and cadastral map.'],
                ],
            ],
            'Property Right and Land Law' => [
                'share' => 11.32,
                'courses' => [
                    'Property Law' => ['code' => 'LAS-108', 'weight' => 0.5, 'general_objective' => 'Understand fundamental concepts of property and property rights; know the legal framework of property rights.'],
                    'Land Law' => ['code' => 'LAS-109', 'weight' => 0.5, 'general_objective' => 'Understand the bifurcated policy, legal and institutional frameworks in rural and urban land administration; understand the history of land tenure systems and learn how it impacted the current land tenure system.'],
                ],
            ],
            'Real Property Investment Analysis' => [
                'share' => 11.32,
                'courses' => [
                    'Real Property Valuation' => ['code' => 'LAS-110', 'weight' => 0.67, 'general_objective' => 'Understand basic concepts of valuation, the steps in valuation process and the three basic approaches to property valuation; know the basic concepts, levels, types and necessary steps to conduct real property market analysis.'],
                    'Quantity Survey' => ['code' => 'LAS-111', 'weight' => 0.33, 'general_objective' => 'Understand how to carry out cost estimation for real property; understand the significant features and relevance of tenders and contracts adopted for engineering works.'],
                ],
            ],
            'Land Use Planning and Development' => [
                'share' => 13.21,
                'courses' => [
                    'Rural and Urban Land Use Planning' => ['code' => 'LAS-112', 'weight' => 0.57, 'general_objective' => 'Understand the basic concepts and approaches of land use planning.'],
                    'Communication & Land Dispute Resolution' => ['code' => 'LAS-113', 'weight' => 0.43, 'general_objective' => 'Understand the basic concepts, process, major obstacles and principles of effective communication in land administration and dispute resolution; know the main types and approaches of land dispute resolution mechanisms; evaluate methods of alternative dispute resolution mechanisms.'],
                ],
            ],
            'Land Tenure and Policy' => [
                'share' => 13.21,
                'courses' => [
                    'Land Tenure and Policy Reform' => ['code' => 'LAS-114', 'weight' => 0.57, 'general_objective' => 'Understand the basic concepts and theoretical foundation of land tenure and policy reform; know the effect of land tenure and policy reform over right of equitable land access, environment and natural resources management, agricultural productivity, food security, social stability, industrial investment, etc.; evaluate the importance of land tenure security and policy reforms for the overall development of the society.'],
                    'Land Acquisition for Development' => ['code' => 'LAS-115', 'weight' => 0.43, 'general_objective' => 'Understand the theoretical foundations and concepts of expropriation for development; know the contents of the Ethiopian laws which regulate compulsory acquisition of land related property and compensation.'],
                ],
            ],
        ];

        foreach ($themesData as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $info) {
                $course = Course::where('code', $info['code'])->first();
                if (! $course) {
                    $this->command->error("Course {$info['code']} not found, skipping.");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    [
                        'weight_percentage' => $info['weight'],
                        'general_objective' => $info['general_objective'],
                    ]
                );

                // K: 85%, S: 11%, A: 4%
                $cognitive = round($info['weight'] * 0.85);
                $psychomotor = round($info['weight'] * 0.11);
                $affective = $info['weight'] - $cognitive - $psychomotor;

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $cognitive,
                        'affective_items' => $affective,
                        'psychomotor_items' => $psychomotor,
                        'total_items' => $info['weight'],
                    ]
                );

                $this->command->info("    [{$themeName}] {$courseName}: {$info['weight']}% ({$cognitive}C + {$affective}A + {$psychomotor}P)");
            }
        }

        $this->command->info('Land Administration and Surveying Exit Exam Blueprint seeded successfully.');
    }
}