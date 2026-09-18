<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TextileApparealMerchandizingBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Textile & Apparel Merchandizing Exit Exam Blueprint...');

        $deptName = 'Textile & Apparel Merchandizing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Textile and Apparel Merchandising',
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
                'name' => 'Textile & Apparel Merchandizing National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Alene Eyasu, Meron Tameru',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basic textile and garment engineering' => [
                'share' => 59,
                'courses' => [
                    'Textile Fibre' => ['code' => 'TPEG2061', 'weight' => 0.081, 'general_objective' => 'Knowing the definition, classification and properties of textile fibers; assessing cotton cultivation, production, classification, grading, structure, properties and applications of seed fibers; enabling knowledge on various kinds of fibers from different origin and their application in clothing.'],
                    'Yarn Manufacturing Technology' => ['code' => 'TENG2061', 'weight' => 0.108, 'general_objective' => 'Introduces the basics of spinning processes with regard to the raw material characteristics (both natural and man-made fibers); enables knowledge of the objectives, principles and overall operational aspects of blow room, carding, combing, drawing and spinning machinery (including rotor spinning), post spinning processes and the properties of the yarns produced.'],
                    'Fabric Manufacturing Technology' => ['code' => 'TENG2062', 'weight' => 0.108, 'general_objective' => 'Introduces techniques and basic processing steps of fabric; analyze the basic techniques of fabric formation; understand basic fabric structural design elements; basic knowledge about woven, knitted and nonwoven fabric manufacturing and the factors affecting the ultimate performance and use of the fabric by the consumer.'],
                    'Fabric Processing Technology' => ['code' => 'TPEG3061', 'weight' => 0.081, 'general_objective' => 'Understanding application of colorants into the textile materials and also principles of textile finishing techniques; apply the basic concept of pretreatment, dyeing, printing on fabric product; analyze the effect of finished fabric on the ultimate performance and use by the consumer.'],
                    'Apparel Production I' => ['code' => 'GENG2072', 'weight' => 0.135, 'general_objective' => 'Understand garment manufacturing processes by means of spreading, marker planning and cutting with different types of spreading techniques and marker planning processes; apply and practice various types of cutting devices, types of patterns, tracing and marking terminologies; recognize different types of pattern layout techniques.'],
                    'Apparel Production II' => ['code' => 'GENG3071', 'weight' => 0.135, 'general_objective' => 'Select appropriate needle and sewing thread for various fabrics; acquire skills on types of stitches classes and practice on various types of sewing machines; develop and design garment products as a project.'],
                    'Quality management system' => ['code' => 'TAMR3131', 'weight' => 0.108, 'general_objective' => 'Explain the history and importance of quality; discuss the definitions of quality; describe the relationship between quality and productivity; analyze and apply the principles of Total Quality Management; recognize and assess the quality organizational structure.'],
                    'Production planning and control' => ['code' => 'TAMR3121', 'weight' => 0.108, 'general_objective' => 'Identify different strategies employed in manufacturing and service industries to plan production and control inventory and identify likely areas for improvement; develop and implement improved planning and control methods for production systems in the garment industry; orient students with the process of project management and various constraints while planning for a project.'],
                    'Product development and costing' => ['code' => 'TAMR3123', 'weight' => 0.135, 'general_objective' => 'Investigate the implications of new product development and deployment with respect to the firm\'s core competencies and as a source of innovation, differentiation and competitiveness; development and management of new product development processes; analyse the cost of a product, its market value and its worth through time in dynamic markets; understand product development according to market specification and the cost and market value of the produced product in each production stage.'],
                ],
            ],
            'Apparel marketing and merchandising' => [
                'share' => 30,
                'courses' => [
                    'Introduction to Merchandising' => ['code' => 'TAMR2111', 'weight' => 0.157, 'general_objective' => 'Demonstrate a basic knowledge of systems used to control the flow of information and merchandise; evaluate approaches that retailers take to manage relationships with their customers; develop an understanding of how retailers manage their merchandise inventory; identify the buying systems used to manage basic and fashion merchandise inventory.'],
                    'Merchandise planning and Control' => ['code' => 'TAMR4113', 'weight' => 0.210, 'general_objective' => 'Develop a basic knowledge of the mathematical concepts and calculations involved in profitable merchandising; apply merchandising formulas such as open-to-buy, mark-up, and stock turnover; analyze and calculate the mark up, mark down and retail price on a certain product.'],
                    'Merchandising strategy' => ['code' => 'TAMR2112', 'weight' => 0.210, 'general_objective' => 'Introduces the fundamental principles of buying, merchandising and accounting for products and services; analyze and develop deep understanding on assortment planning, locating resources, ordering merchandise and just-in-time or quick response inventory control; develop pricing for profit and financial statements, ratios and accounting vocabulary.'],
                    'Consumer behavior' => ['code' => 'TAMR4143', 'weight' => 0.210, 'general_objective' => 'Explain and apply the key terms, definitions and concepts used in the study of consumer behavior; critically evaluate the effectiveness of various advertisements and promotions and their attempts to influence the behavior of individuals; analyze the trends in consumer behavior and apply them to the marketing of an actual product or service.'],
                    'Fashion Communication and Branding' => ['code' => 'TAMR2114', 'weight' => 0.210, 'general_objective' => 'Know the concepts of fashion communication and branding; analyze the elements of branding; identify and know the top fashion apparel brands in the world; develop brand by using and collaborating elements of branding.'],
                ],
            ],
            'Trade policy and supply chain management' => [
                'share' => 11,
                'courses' => [
                    'International Trade and documentation' => ['code' => 'TAMR3161', 'weight' => 0.571, 'general_objective' => 'Master the procedure of international trade transaction; grasp practical knowledge of the export-import procedure, documentation and formalities; learn how to make required documents and international sales contract; know how to find information of international trade and appreciate the opportunities offered by international trade.'],
                    'Global Sourcing in Textile and Apparel Business' => ['code' => 'TAMR2162', 'weight' => 0.428, 'general_objective' => 'Expose students to leading edge concepts and principles in strategic sourcing as pursued by leading edge firms; generate student interest in pursuing sourcing as a viable career opportunity; provide applied learning opportunities in strategic sourcing through a combination of case analyses, sourcing projects and article reviews; develop student expertise in team building, presentation, analytical and report writing skills.'],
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

        $this->command->info('Textile & Apparel Merchandizing Exit Exam Blueprint seeded successfully.');
    }
}