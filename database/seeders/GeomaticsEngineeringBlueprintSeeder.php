<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeomaticsEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Geomatics Engineering Exit Exam Blueprint...');

        $deptName = 'Geomatics Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Geomatics Engineering',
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
                'name' => 'Geomatics Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Tibebu Manaye, Tamirat Kasahun',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basic of Surveying' => [
                'share' => 10.53,
                'courses' => [
                    'Introduction to Surveying' => ['code' => 'GEO-101', 'weight' => 0.5, 'general_objective' => 'Explain the basic concepts of surveying, describe branches and application of surveying, explain basic surveying instruments, units of measurements, scales, precision, accuracy, errors and mistakes, corrections, angles and vertical distance measurement, direction, traversing, and explain basic measurement in surveying.'],
                    'Construction Surveying' => ['code' => 'GEO-102', 'weight' => 0.5, 'general_objective' => 'The student understands the principle of setting out of all civil works like highway, building, irrigation.'],
                ],
            ],
            'GIS and Cartography' => [
                'share' => 36.84,
                'courses' => [
                    'Introduction to Cartography' => ['code' => 'GEO-103', 'weight' => 0.14, 'general_objective' => 'Students will be able to design and compile different purpose maps.'],
                    'Digital Cartography' => ['code' => 'GEO-104', 'weight' => 0.14, 'general_objective' => 'Upon successful completion of the course, students will be able to project and compile maps using recommended software programs.'],
                    'Topographic Surveying' => ['code' => 'GEO-105', 'weight' => 0.14, 'general_objective' => 'Students will be able to produce a topographic map of an area tied into a closed traverse, using stadia, total station and software by recording physical features such as structures, utilities, land forms, water boundaries, vegetation, etc.'],
                    'GIS I' => ['code' => 'GEO-106', 'weight' => 0.14, 'general_objective' => 'The students will be able to explore fundamental principles of Geographic Information Systems (GIS) and its applications including hardware and software.'],
                    'GIS II' => ['code' => 'GEO-107', 'weight' => 0.14, 'general_objective' => 'Students will be able to provide an understanding of spatial analysis techniques available within GIS environment.'],
                    'Spatial Database Management System' => ['code' => 'GEO-108', 'weight' => 0.14, 'general_objective' => 'Student understand the concept of explain spatial data organization structures at various spatial scales; create conceptual models of data using top down and bottom up approaches; translate conceptual models to logical and physical data models using GIS database software.'],
                    'Cadastral Surveying' => ['code' => 'GEO-109', 'weight' => 0.14, 'general_objective' => 'Understand the concept of cadastral survey and property registration.'],
                ],
            ],
            'Remote Sensing and Photogrammetry' => [
                'share' => 21.05,
                'courses' => [
                    'Introduction to Remote Sensing' => ['code' => 'GEO-110', 'weight' => 0.25, 'general_objective' => 'Students will be able to understand the concepts of remote sensing and handle the image processing; understand the advantage of remote sensing in different applications.'],
                    'Digital Image Analysis' => ['code' => 'GEO-111', 'weight' => 0.25, 'general_objective' => 'Students will be able to have working knowledge of sophisticated methods and techniques for collecting, processing and analysing remotely sensed data; as well as the theory and practice of undertaking remote sensing projects.'],
                    'Introduction to Photogrammetry' => ['code' => 'GEO-112', 'weight' => 0.25, 'general_objective' => 'Students will be able to read, interpret and use aerial photographs for various purposes, particularly for plotting topographic maps and measurements.'],
                    'Analytical Photogrammetry' => ['code' => 'GEO-113', 'weight' => 0.25, 'general_objective' => 'Students will be able to understand the concepts of analytical photogrammetric principles.'],
                ],
            ],
            'Geodesy' => [
                'share' => 21.05,
                'courses' => [
                    'Introduction to Geodesy' => ['code' => 'GEO-114', 'weight' => 0.25, 'general_objective' => 'Students will be able to calculate two-dimensional control surveying, identify strengths and weaknesses of different map projection coordinate systems, and perform forward and inverse computations in zones using the transverse Mercator map projection.'],
                    'Advanced Geodesy' => ['code' => 'GEO-115', 'weight' => 0.25, 'general_objective' => 'Students will be able to explain the concept of physical geodesy, gravity measurements, reduce gravity observation and explain coordinate transformation parameters.'],
                    'Theory of Errors and Adjustment Computations' => ['code' => 'GEO-116', 'weight' => 0.25, 'general_objective' => 'Students will be able to understand the basic statistical concepts related to small data sets, identify random error theory including the normal distribution, standard normal distribution, identify random error sources and propagation, and identify propagation of random errors in indirectly measured quantities.'],
                    'Global Positioning System (GPS)' => ['code' => 'GEO-117', 'weight' => 0.25, 'general_objective' => 'Explain the differences between planar, spherical, ellipsoidal and geodetic surfaces in surveying; discuss the source of GPS data and the satellite coverage required for XYZ measurements; identify sources of errors in satellite survey data input; convert latitude and longitude readings to northing and easting distances on a spherical surface.'],
                ],
            ],
            'Transportation and Highway Engineering' => [
                'share' => 10.53,
                'courses' => [
                    'Transportation Planning' => ['code' => 'GEO-118', 'weight' => 0.5, 'general_objective' => 'Understand the fundamentals of urban transportation planning and the types of skills and knowledge that transportation planners need and application of the results of the forecasting to identify the right type of the transportation system needed to cater to the future demand and quantify the same.'],
                    'Highway Engineering I' => ['code' => 'GEO-119', 'weight' => 0.5, 'general_objective' => 'Students will also be able to understand the elements on selection of new route, develop and apply concepts of geometric design for rural and urban roads and highways.'],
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

        $this->command->info('Geomatics Engineering Exit Exam Blueprint seeded successfully.');
    }
}