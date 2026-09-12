<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalityAndTourismManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Hospitality and Tourism Management Exit Exam Blueprint...');

        $deptName = 'Hospitality and Tourism Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Hospitality and Tourism Management',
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
                'name' => 'Hospitality and Tourism Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Demeke Kibru and Dawit Solomon',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Travel and Tourism' => [
                'share' => 21,
                'courses' => [
                    'Introduction to Travel and Tourism' => ['code' => 'HSTM-101', 'weight' => 7, 'general_objective' => 'Analyze the constraints of tourism development and Address the means of developing tourism in the system and the organization.'],
                    'Cultural Tourism Resources of Eth.' => ['code' => 'HSTM-102', 'weight' => 7, 'general_objective' => 'Identify categories of cultural tourism Understand values and significance of cultural tourism resources. Recognize cultural heritage sites in Ethiopia Identify the world heritage sites of Ethiopia'],
                    'Natural Tourism Resources of Ethiopia' => ['code' => 'HSTM-103', 'weight' => 7, 'general_objective' => 'Identify categories of resources & natural tourism resources Know value of natural tourism resources. Distinguish the natural heritage sites in Ethiopia Differentiate types of protected areas in Ethiopia'],
                ],
            ],
            'Basic Hospitality Operations' => [
                'share' => 7,
                'courses' => [
                    'Introduction to Hospitality Operations' => ['code' => 'HSTM-104', 'weight' => 7, 'general_objective' => 'Appreciate how hotel operates Identify factors for classifying hotels Recognize the organizational structure of hotels'],
                ],
            ],
            'Hospitality Operations' => [
                'share' => 28,
                'courses' => [
                    'Front Office Management' => ['code' => 'HSTM-105', 'weight' => 7, 'general_objective' => 'To describe the organization of the front office department, to identify guest services and guest accounting tasks appropriate to stages of the traditional guest cycle, To explain the function and operation of the various systems forms, equipment, & computer applications found in the front office'],
                    'F & B Procurement & Control' => ['code' => 'HSTM-106', 'weight' => 7, 'general_objective' => 'Identify and understand systems and problems of food and beverage control, standards, controlling process, concepts used in food and beverage control department Examine food and beverage costs and sales'],
                    'Food and beverage service' => ['code' => 'HSTM-107', 'weight' => 7, 'general_objective' => "State types of food and beverage service outlets Understand the organization of food & beverage service personnel Know basic service equipment's of food & beverage service Recognize the attributes of food & beverage service personnel Appreciate basic technical and interpersonal skills Understand menu types and cover Appreciate the classic menu sequence and classes of menu Empathize food & beverage service sequence Understand legal considerations of food & beverage service establishments Recognize sales promotion and customer relations tips"],
                    'Housekeeping Management' => ['code' => 'HSTM-108', 'weight' => 7, 'general_objective' => 'Describe the role of housekeeping department in hospitality operations Understand the managerial skills necessary to efficiently operate housekeeping activities Understand and distinguish the relationship between housekeeping and other departments in the hotel'],
                ],
            ],
            'Hospitality & Tourism Marketing' => [
                'share' => 12,
                'courses' => [
                    'Marketing for Hospitality & Tourism' => ['code' => 'HSTM-109', 'weight' => 7, 'general_objective' => 'Recognize the basic principles of marketing mix in tourism industry and hotels Understand the type of tourism products and services Identify marketing strategies pertaining to tourism and hospitality management Apply various marketing methods and skills, specifically in the field of tourism & hospitality.'],
                    'Customer Care, Service & Hospitality Ethics' => ['code' => 'HSTM-110', 'weight' => 4, 'general_objective' => 'Understand customers in order to provide appropriate customer service Perform service provision activities with appropriate personal qualities Provide proper service in order to satisfy customers and establish good customer relationship Perform customer services in accordance with proper customers handling principles and techniques'],
                ],
            ],
            'Tourism Development and Management' => [
                'share' => 21,
                'courses' => [
                    'Tourism Dev.t Policy & Planning' => ['code' => 'HSTM-111', 'weight' => 7, 'general_objective' => 'To describe theories of tourism planning and development To discuss the importance of tourism planning & development To outline different approaches to tourism planning To describe the elements of a tourism policy model and how these elements are used to form a tourism policy for a destination To outline the tourism planning process and different phases of that process To analyze the tourism development of a destination To explain different strategies of managing tourism growth'],
                    'Sustainable Tourism Management' => ['code' => 'HSTM-112', 'weight' => 7, 'general_objective' => 'Develop an awareness of the environmental, socio-cultural and economic impacts of sustainable tourism. Acquire knowledge of the possible measures to readdress the negative impacts of tourism and optimize the positive impacts of tourism. Understanding and appreciation of sustainability in tourism and incorporate the principles of sustainable tourism into developing and managing tourism destinations and products.'],
                    'Tourism Destination Development & Mgmt.' => ['code' => 'HSTM-113', 'weight' => 7, 'general_objective' => "Analyze the basic steps and activities involved in destination development and management and the strategic foundations of destinations focusing on Situation analysis. To know about destination life cycle; destination product development and how to properly manage a destination so as to increase its sustainability through ensuring quality of visitors' experience by applying appropriate managerial decisions at every stage of the life cycle"],
                ],
            ],
            'Tourism Business Operations' => [
                'share' => 12,
                'courses' => [
                    'Travel Agency & Tour Operation Management' => ['code' => 'HSTM-114', 'weight' => 7, 'general_objective' => 'Understand travel agency and tour operation business and international travel formalities Know the role and function of travel agency Design tour itinerary and know basics of calculating airline fares Understand tour operators and tour packages Know how to contract, cost and reserve travel and tourism products and be familiar with tour operation practices.'],
                    'Principles & Practices of Tour Guiding' => ['code' => 'HSTM-115', 'weight' => 5, 'general_objective' => 'Identify and evaluate all requirements and qualities of a good tour guide and provide training, guiding service.'],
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

        $this->command->info('Hospitality and Tourism Management Exit Exam Blueprint seeded successfully.');
    }
}