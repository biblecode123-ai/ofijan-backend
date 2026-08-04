<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Department;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Departments, Courses, Chapters, Topics, and Blueprints...');

        $college = College::firstOrCreate(['name' => 'Natural & Computational Sciences']);

        $biotechDept = Department::updateOrCreate(
            ['name' => 'BSc Biotechnology'],
            ['abbreviation' => 'Biotech', 'college_id' => $college->id]
        );
        $mathDept = Department::updateOrCreate(
            ['name' => 'BSc Mathematics'],
            ['abbreviation' => 'Math', 'college_id' => $college->id]
        );

        $this->seedBiotechnology($biotechDept);
        $this->seedMathematics($mathDept);

        $this->command->info('All data seeded successfully.');
    }

    private function ensureCourse(Department $dept, string $name, string $code, int $credits): Course
    {
        $course = Course::updateOrCreate(
            ['name' => $name],
            ['code' => $code, 'credit_hours' => $credits, 'is_active' => true]
        );
        DB::table('course_department')->updateOrInsert(
            ['course_id' => $course->id, 'department_id' => $dept->id],
            ['created_at' => now(), 'updated_at' => now()]
        );
        return $course;
    }

    private function seedChaptersAndTopics(Course $course, array $chapters): void
    {
        $order = 0;
        foreach ($chapters as $chapterName => $topics) {
            $chapter = Chapter::updateOrCreate(
                ['course_id' => $course->id, 'name' => $chapterName],
                ['order_index' => $order++, 'is_active' => true]
            );
            foreach ($topics as $topicName) {
                Topic::updateOrCreate(
                    ['chapter_id' => $chapter->id, 'topic_name' => $topicName],
                    ['is_active' => true]
                );
            }
        }
    }

    private function seedBlueprintTheme(Blueprint $blueprint, string $themeName, float $share, array $coursesData, Department $dept): void
    {
        $theme = BlueprintTheme::updateOrCreate(
            ['blueprint_id' => $blueprint->id, 'name' => $themeName],
            ['theme_share_percentage' => $share]
        );

        foreach ($coursesData as $courseName => $info) {
            $course = $this->ensureCourse($dept, $courseName, $info['code'], $info['credits']);

            if (isset($info['chapters'])) {
                $this->seedChaptersAndTopics($course, $info['chapters']);
            }

            $bc = BlueprintCourse::updateOrCreate(
                ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                [
                    'weight_percentage' => $info['weight'],
                    'credit_hours' => $info['credits'],
                    'general_objective' => $info['general_objective'] ?? null,
                ]
            );

            if (isset($info['specific_objectives'])) {
                $bc->specific_objectives = $info['specific_objectives'];
                $bc->save();
            }

            BlueprintItemDistribution::updateOrCreate(
                ['blueprint_course_id' => $bc->id],
                [
                    'cognitive_items' => $info['cognitive'] ?? rand(12, 20),
                    'affective_items' => $info['attitude'] ?? rand(3, 8),
                    'psychomotor_items' => $info['psychomotor'] ?? rand(2, 5),
                    'total_items' => ($info['cognitive'] ?? 15) + ($info['attitude'] ?? 5) + ($info['psychomotor'] ?? 3),
                ]
            );

            $cog = $info['cognitive'] ?? '?';
            $att = $info['attitude'] ?? '?';
            $psy = $info['psychomotor'] ?? '?';
            $this->command->info("    [{$themeName}] {$courseName}: {$info['credits']}cr {$info['weight']}% ({$cog}C + {$att}A + {$psy}P)");
        }
    }

    private function seedBiotechnology(Department $dept): void
    {
        $this->command->info("  Seeding BSc Biotechnology...");

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'academic_year_ec' => '2018 E.C.',
                'published_date' => 'January, 2026',
                'compiled_by' => 'BSc Biotechnology Curriculum Committee',
            ]
        );

        $themes = [
            'Industrial and Microbial Biotechnology' => [
                'share' => 25,
                'courses' => [
                    'Microbial Biotechnology' => [
                        'code' => 'BTEC 301', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Assess the application of microbes in industrial, agricultural and environmental biotechnology',
                        'specific_objectives' => [
                            ['content' => 'Industrial microbes isolation and improvement', 'outcome' => 'Perform microbial screening, isolation, and improvement techniques', 'share' => 33.33],
                            ['content' => 'Microbial fermentation', 'outcome' => 'Analyze the processes involved in microbial fermentation technologies', 'share' => 33.33],
                            ['content' => 'Application of microbes', 'outcome' => 'Describe the applications of microbes in industrial, agricultural and environmental biotechnology', 'share' => 33.33],
                        ],
                        'chapters' => [
                            'Industrial microbes isolation and improvement' => ['Microbial screening', 'Isolation techniques', 'Improvement methods'],
                            'Microbial fermentation' => ['Fermentation technologies', 'Processes'],
                            'Application of microbes' => ['Industrial applications', 'Agricultural applications', 'Environmental applications'],
                        ],
                    ],
                    'Food Biotechnology' => [
                        'code' => 'BTEC 302', 'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Applying the fundamental principle and processing of food technologies',
                        'specific_objectives' => [
                            ['content' => 'Flavor and additives in food industries', 'outcome' => 'Recognize food flavor and additives in food industries', 'share' => 16.67],
                            ['content' => 'Genetically modified food', 'outcome' => 'Debate advantage and disadvantage of genetically modified foods', 'share' => 16.67],
                            ['content' => 'Animals-based foods and dairy industry', 'outcome' => 'Identify the fundamental principle and processing of meat and dairy industry', 'share' => 16.67],
                            ['content' => 'Fruits, vegetables and beverages', 'outcome' => 'Explain the fundamental principle and processing of Fruits, vegetables and beverages', 'share' => 16.67],
                            ['content' => 'Food borne disease', 'outcome' => 'Identify the factors associated with food spoilage and foodborne diseases', 'share' => 16.67],
                            ['content' => 'Food safety and security', 'outcome' => 'Apply food safety and security principles and practices', 'share' => 16.67],
                        ],
                        'chapters' => [
                            'Flavor and additives in food industries' => ['Food flavor', 'Food additives'],
                            'Genetically modified food' => ['Advantages', 'Disadvantages'],
                            'Animals-based foods and dairy industry' => ['Meat processing', 'Dairy processing'],
                            'Fruits, vegetables and beverages' => ['Fruits processing', 'Vegetables processing', 'Beverages processing'],
                            'Food borne disease' => ['Food spoilage', 'Foodborne pathogens'],
                            'Food safety and security' => ['Safety principles', 'Security practices'],
                        ],
                    ],
                    'Industrial Biotechnology' => [
                        'code' => 'BTEC 303', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Apply the principles of biotechnology industries to develop bio-based products',
                        'specific_objectives' => [
                            ['content' => 'Industrial Microbial growth', 'outcome' => 'Describe growth of microorganism in industrial setting', 'share' => 25],
                            ['content' => 'Bioreactor and Fermentation process', 'outcome' => 'Choose different types of bioreactor and process for bio based product formation', 'share' => 25],
                            ['content' => 'Downstream processing', 'outcome' => 'Perform product formation, purification and recovery processes and technologies', 'share' => 25],
                            ['content' => 'Microbial industrial products', 'outcome' => 'Comprehend the applications of microbes for the production of different biotechnologically valuable products', 'share' => 25],
                        ],
                        'chapters' => [
                            'Industrial Microbial growth' => ['Growth phases', 'Growth kinetics'],
                            'Bioreactor and Fermentation process' => ['Bioreactor types', 'Fermentation modes'],
                            'Downstream processing' => ['Purification', 'Recovery'],
                            'Microbial industrial products' => ['Valuable products', 'Applications'],
                        ],
                    ],
                    'Enzyme Technology' => [
                        'code' => 'BTEC 304', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Apply the process of enzyme production and their wide application for different commercial products',
                        'specific_objectives' => [
                            ['content' => 'Biocatalysts', 'outcome' => 'Discuss the basics of enzyme properties, nomenclatures and classifications', 'share' => 16.67],
                            ['content' => 'Enzyme mechanism and kinetics', 'outcome' => 'Perform a biochemical calculation for enzyme kinetics', 'share' => 16.67],
                            ['content' => 'Enzyme production', 'outcome' => 'Describe enzymes production, purification and recovery', 'share' => 16.67],
                            ['content' => 'Enzyme Immobilization', 'outcome' => 'Perform methods of enzyme immobilization', 'share' => 16.67],
                            ['content' => 'Enzyme engineering', 'outcome' => 'Explain methods of enzyme engineering', 'share' => 16.67],
                            ['content' => 'Application of Enzymes', 'outcome' => 'Discuss various application of enzymes in different industrial processes', 'share' => 16.67],
                        ],
                        'chapters' => [
                            'Biocatalysts' => ['Enzyme properties', 'Nomenclature', 'Classification'],
                            'Enzyme mechanism and kinetics' => ['Mechanism', 'Kinetics calculations'],
                            'Enzyme production' => ['Production methods', 'Purification', 'Recovery'],
                            'Enzyme Immobilization' => ['Immobilization methods'],
                            'Enzyme engineering' => ['Engineering methods'],
                            'Application of Enzymes' => ['Industrial applications'],
                        ],
                    ],
                ],
            ],
            'Agricultural Biotechnology' => [
                'share' => 19.2,
                'courses' => [
                    'Plant Biotechnology' => [
                        'code' => 'BTEC 401', 'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Understanding gene transfer, cloning, Crop improvement technology and GMO',
                        'specific_objectives' => [
                            ['content' => 'Gene Cloning and transfer', 'outcome' => 'Articulate Agrobacterium-mediated transformation', 'share' => 20],
                            ['content' => 'Transplastomics and its importance', 'outcome' => 'Explain the concepts of transcriptomics', 'share' => 20],
                            ['content' => 'Marker assisted Selection analysis', 'outcome' => 'Analyze Marker assisted selection procedures', 'share' => 20],
                            ['content' => 'Crop improvement technology', 'outcome' => 'Discuss Gene silencing by RNAi and Virus induced gene silencing', 'share' => 20],
                            ['content' => 'Genetic engineering in plant', 'outcome' => 'Apply techniques in genetic engineering processes', 'share' => 20],
                        ],
                        'chapters' => [
                            'Gene Cloning and transfer' => ['Agrobacterium-mediated transformation', 'Gene cloning'],
                            'Transplastomics' => ['Transcriptomics concepts'],
                            'Marker assisted Selection' => ['Selection procedures'],
                            'Crop improvement technology' => ['RNAi silencing', 'VIGS'],
                            'Genetic engineering in plant' => ['Genetic engineering techniques'],
                        ],
                    ],
                    'Animal Biotechnology' => [
                        'code' => 'BTEC 402', 'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Assess fertilization and Embryogenesis, cell culture techniques and genetic engineering in animals',
                        'specific_objectives' => [
                            ['content' => 'Fertilization and Embryogenesis in animals', 'outcome' => 'Internalize fertilization and Embryogenesis', 'share' => 33.33],
                            ['content' => 'Animal cells and tissue culture', 'outcome' => 'Perform the animal cell culture techniques', 'share' => 33.33],
                            ['content' => 'Genetic engineering in animals', 'outcome' => 'Illustrate the principles of genetic engineering in animals', 'share' => 33.33],
                        ],
                        'chapters' => [
                            'Fertilization and Embryogenesis' => ['Fertilization', 'Embryogenesis'],
                            'Animal cells and tissue culture' => ['Cell culture techniques'],
                            'Genetic engineering in animals' => ['Principles'],
                        ],
                    ],
                    'Plant Cell and Tissue Culture' => [
                        'code' => 'BTEC 403', 'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Understand the formulation and combination of media for the growth of different culture',
                        'specific_objectives' => [
                            ['content' => 'Plant tissue culture media', 'outcome' => 'Formulate different combinations of media for the growth of plant cell', 'share' => 33.33],
                            ['content' => 'Plant growth hormones', 'outcome' => 'Manipulate application and function of the growth hormones', 'share' => 33.33],
                            ['content' => 'Plant production from haploid material, somatic embryogenesis and meristem culture', 'outcome' => 'Precise handling of plant production techniques', 'share' => 33.33],
                        ],
                        'chapters' => [
                            'Plant tissue culture media' => ['Media formulation', 'Media combinations'],
                            'Plant growth hormones' => ['Growth hormones', 'Application'],
                            'Plant production' => ['Haploid material', 'Somatic embryogenesis', 'Meristem culture'],
                        ],
                    ],
                ],
            ],
            'Basic Biotechnology' => [
                'share' => 16.5,
                'courses' => [
                    'Molecular Biology' => [
                        'code' => 'BTEC 201', 'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Know the central dogma of molecular biology - DNA replication, transcription and translation processes',
                        'specific_objectives' => [
                            ['content' => 'Structure and function of nucleic acids', 'outcome' => 'Explain the structure of nucleic acids', 'share' => 20],
                            ['content' => 'DNA replication', 'outcome' => 'Describe mechanism of DNA replication', 'share' => 20],
                            ['content' => 'Gene expression', 'outcome' => 'Illustrate mechanism of transcription and translation in prokaryotes and eukaryotes', 'share' => 20],
                            ['content' => 'Regulation of gene expression', 'outcome' => 'Recognize mechanism of gene regulation in prokaryotes and eukaryotes', 'share' => 20],
                            ['content' => 'Mutation and repair mechanism', 'outcome' => 'Categorize types of mutation and repair mechanisms', 'share' => 20],
                        ],
                        'chapters' => [
                            'Structure and function of nucleic acids' => ['DNA structure', 'RNA structure'],
                            'DNA replication' => ['Replication mechanism'],
                            'Gene expression' => ['Transcription', 'Translation'],
                            'Regulation of gene expression' => ['Prokaryotic regulation', 'Eukaryotic regulation'],
                            'Mutation and repair mechanism' => ['Mutation types', 'Repair mechanisms'],
                        ],
                    ],
                    'Techniques in Molecular Biology' => [
                        'code' => 'BTEC 202', 'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Acquire the basic skills in molecular biology',
                        'specific_objectives' => [
                            ['content' => 'Safety, precaution and handling of laboratory equipment', 'outcome' => 'Exercise the basic skills involved in handling biotechnological laboratory activities', 'share' => 33.33],
                            ['content' => 'Basic laboratory techniques in molecular biology', 'outcome' => 'Conduct the basic molecular biology and biotechnology techniques', 'share' => 33.33],
                            ['content' => 'Sequencing methods', 'outcome' => 'Identify different sequencing techniques', 'share' => 33.33],
                        ],
                        'chapters' => [
                            'Laboratory safety' => ['Precaution', 'Equipment handling'],
                            'Basic laboratory techniques' => ['Molecular biology techniques', 'Biotechnology techniques'],
                            'Sequencing methods' => ['Sequencing techniques'],
                        ],
                    ],
                ],
            ],
            'Medical Biotechnology' => [
                'share' => 14.7,
                'courses' => [
                    'Medical Biotechnology' => [
                        'code' => 'BTEC 501', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'To understand overall application of medical biotechnology in treatment of diseases',
                        'specific_objectives' => [
                            ['content' => 'Cancer biology and genetics', 'outcome' => 'Describe about cancer, its types and treatment', 'share' => 20],
                            ['content' => 'Disease diagnosis', 'outcome' => 'Analyze applications of medical biotechnology in disease diagnosis', 'share' => 20],
                            ['content' => 'Simple Proteins and Therapeutic Agents and Disease treatment', 'outcome' => 'Appreciate the applications of proteins as therapeutic agents', 'share' => 20],
                            ['content' => 'Hybridoma technology', 'outcome' => 'Articulate the production of monoclonal Antibody', 'share' => 20],
                            ['content' => 'Stem cell technology', 'outcome' => 'Internalize stem cell, gene therapy', 'share' => 20],
                        ],
                        'chapters' => [
                            'Cancer biology and genetics' => ['Cancer types', 'Cancer treatment'],
                            'Disease diagnosis' => ['Diagnostic applications'],
                            'Therapeutic Agents' => ['Proteins as therapeutic agents'],
                            'Hybridoma technology' => ['Monoclonal antibody production'],
                            'Stem cell technology' => ['Stem cells', 'Gene therapy'],
                        ],
                    ],
                    'Immunology and Immunotechnology' => [
                        'code' => 'BTEC 502', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Know the basic principles of immunology and immunotechnology',
                        'specific_objectives' => [
                            ['content' => 'Cell and organ of the immune system', 'outcome' => 'Describe the structure and function of each cell and organ of the immune system', 'share' => 20],
                            ['content' => 'Types of immunity', 'outcome' => 'Compare and contrast different types of immunity', 'share' => 20],
                            ['content' => 'Complement system and antigen antibody interaction', 'outcome' => 'Explain the complement system and antigen antibody interaction', 'share' => 20],
                            ['content' => 'Immunological techniques', 'outcome' => 'Perform different immunological techniques', 'share' => 20],
                            ['content' => 'Immunization', 'outcome' => 'Appreciate the benefit of immunization', 'share' => 20],
                        ],
                        'chapters' => [
                            'Immune system cells and organs' => ['Immune cells', 'Immune organs'],
                            'Types of immunity' => ['Innate immunity', 'Adaptive immunity'],
                            'Complement and antigen-antibody' => ['Complement system', 'Antigen-antibody interaction'],
                            'Immunological techniques' => ['Techniques'],
                            'Immunization' => ['Immunization benefits'],
                        ],
                    ],
                ],
            ],
            'Environmental Biotechnology' => [
                'share' => 12.8,
                'courses' => [
                    'Environmental Biotechnology' => [
                        'code' => 'BTEC 601', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Know the methods used for removal of pollutants and wastes from the environment using biological methods',
                        'specific_objectives' => [
                            ['content' => 'Environmental Pollution and pollution control method', 'outcome' => 'Identify types of pollution and pollution control methods', 'share' => 16.67],
                            ['content' => 'Waste and waste management', 'outcome' => 'List types of waste and waste management techniques', 'share' => 16.67],
                            ['content' => 'Biological wastewater treatment', 'outcome' => 'Express the process of biological wastewater treatment method', 'share' => 16.67],
                            ['content' => 'Bioremediation', 'outcome' => 'Perform different types of bioremediation process', 'share' => 16.67],
                            ['content' => 'Biological Remediation Processes for heavy metal pollutants in wastewater', 'outcome' => 'Explain heavy metal pollutant removal methods', 'share' => 16.67],
                            ['content' => 'Vermitechnology', 'outcome' => 'Justify the role of vermitechnology in environmental cleaning process', 'share' => 16.67],
                        ],
                        'chapters' => [
                            'Environmental Pollution' => ['Pollution types', 'Control methods'],
                            'Waste management' => ['Waste types', 'Management techniques'],
                            'Biological wastewater treatment' => ['Treatment methods'],
                            'Bioremediation' => ['Bioremediation types'],
                            'Heavy metal remediation' => ['Removal methods'],
                            'Vermitechnology' => ['Vermitechnology role'],
                        ],
                    ],
                    'Biosafety and Intellectual Property Rights' => [
                        'code' => 'BTEC 602', 'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Understand environmental problems posed by human and natural phenomena',
                        'specific_objectives' => [
                            ['content' => 'Principles of risk and Risk management', 'outcome' => 'Perceive types of risk and method of management of risks', 'share' => 25],
                            ['content' => 'Biosafety Issues/Concerns Worldwide', 'outcome' => 'Recall areas of public concern in biotechnology', 'share' => 25],
                            ['content' => 'Analysis and Building of Biosafety Regulatory Framework', 'outcome' => 'Sense biosafety issues of biotechnology', 'share' => 25],
                            ['content' => 'Genetically Modified Organisms (GMOs) and biosafety policy', 'outcome' => 'Debate the impact of GMO and biosafety issues', 'share' => 25],
                        ],
                        'chapters' => [
                            'Risk management' => ['Risk types', 'Management methods'],
                            'Biosafety issues' => ['Public concerns'],
                            'Biosafety regulatory framework' => ['Framework building'],
                            'GMOs and biosafety policy' => ['GMO impact', 'Biosafety policy'],
                        ],
                    ],
                ],
            ],
            'Genomics and Bioinformatics' => [
                'share' => 11.9,
                'courses' => [
                    'Genetic Engineering' => [
                        'code' => 'BTEC 404', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Understand what genetic engineering is and its application in various discipline',
                        'specific_objectives' => [
                            ['content' => 'Vectors in Recombinant DNA Technology', 'outcome' => 'List different types of vectors in genetic engineering', 'share' => 16.67],
                            ['content' => 'Enzymes in Genetic Engineering and their Mechanism of Action', 'outcome' => 'Explain the applications of enzymes in genetic engineering', 'share' => 16.67],
                            ['content' => 'Nucleic acid hybridization and amplification', 'outcome' => 'Discuss types of nucleic acid hybridization techniques', 'share' => 16.67],
                            ['content' => 'Construction of DNA libraries', 'outcome' => 'Describe types of DNA library', 'share' => 16.67],
                            ['content' => 'Transgenic Science and Genetic improvement', 'outcome' => 'Recognize the application of transgenic science in genetic improvement', 'share' => 16.67],
                            ['content' => 'Gene Therapy, Introduction and Methods', 'outcome' => 'Explain the gene therapy methods', 'share' => 16.67],
                        ],
                        'chapters' => [
                            'Vectors in Recombinant DNA Technology' => ['Vector types'],
                            'Enzymes in Genetic Engineering' => ['Enzyme applications', 'Mechanism of action'],
                            'Nucleic acid hybridization and amplification' => ['Hybridization techniques'],
                            'Construction of DNA libraries' => ['Library types'],
                            'Transgenic Science' => ['Transgenic applications'],
                            'Gene Therapy' => ['Gene therapy methods'],
                        ],
                    ],
                    'Bioinformatics' => [
                        'code' => 'BTEC 405', 'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Know molecular data analysis and tools',
                        'specific_objectives' => [
                            ['content' => 'Biological database and methods of information retrieval from biological database', 'outcome' => 'List different types of biological databases for information retrieval', 'share' => 16.67],
                            ['content' => 'Sequence alignment', 'outcome' => 'Compare and contrast pairwise and multiple alignment', 'share' => 16.67],
                            ['content' => 'Sequence-based database similarity searching', 'outcome' => 'Perform nucleic acid and protein sequence alignment and analyze the results', 'share' => 16.67],
                            ['content' => 'Methods of phylogenetic analysis', 'outcome' => 'Construct phylogenetic tree using distance and character based approaches', 'share' => 16.67],
                            ['content' => 'Protein structure prediction and primer designing', 'outcome' => 'Design different types of primers and probes', 'share' => 16.67],
                            ['content' => '3D structure of proteins', 'outcome' => 'Identify the 3D structure of a protein', 'share' => 16.67],
                        ],
                        'chapters' => [
                            'Biological databases' => ['Database types', 'Information retrieval'],
                            'Sequence alignment' => ['Pairwise alignment', 'Multiple alignment'],
                            'Similarity searching' => ['Nucleic acid alignment', 'Protein alignment'],
                            'Phylogenetic analysis' => ['Distance-based', 'Character-based'],
                            'Protein structure prediction' => ['Primer design', 'Probe design'],
                            '3D protein structure' => ['Structure identification'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($themes as $themeName => $themeInfo) {
            $this->seedBlueprintTheme($blueprint, $themeName, $themeInfo['share'], $themeInfo['courses'], $dept);
        }
    }

    private function seedMathematics(Department $dept): void
    {
        $this->command->info("  Seeding BSc Mathematics...");

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'academic_year_ec' => '2018 E.C.',
                'published_date' => 'January, 2026',
                'compiled_by' => 'BSc Mathematics Curriculum Committee',
            ]
        );

        $themes = [
            'Analysis' => [
                'share' => 37,
                'courses' => [
                    'Calculus I' => [
                        'code' => 'MATH 101', 'weight' => 9, 'credits' => 4,
                        'cognitive' => 6, 'attitude' => 1, 'psychomotor' => 2,
                        'general_objective' => 'Understand the fundamental concepts of limits, continuity, differentiation and integration',
                        'specific_objectives' => [
                            ['content' => 'Limits and Continuity', 'outcome' => 'Evaluate limits and determine continuity of functions', 'share' => 25],
                            ['content' => 'Derivatives', 'outcome' => 'Apply differentiation rules to find derivatives', 'share' => 25],
                            ['content' => 'Applications of derivatives', 'outcome' => 'Solve real-world problems using derivatives', 'share' => 25],
                            ['content' => 'Integration', 'outcome' => 'Apply integration techniques to evaluate integrals', 'share' => 25],
                        ],
                        'chapters' => [
                            'Analysis' => ['Limits', 'Continuity', 'Derivatives', 'Applications of derivatives', 'Integration', 'Applications of integration'],
                        ],
                    ],
                    'Calculus II' => [
                        'code' => 'MATH 102', 'weight' => 9, 'credits' => 4,
                        'cognitive' => 5, 'attitude' => 2, 'psychomotor' => 2,
                        'general_objective' => 'Extend knowledge of calculus to advanced integration, sequences and series',
                        'specific_objectives' => [
                            ['content' => 'Inverse functions', 'outcome' => 'Find and graph inverse functions', 'share' => 12.5],
                            ['content' => 'Advanced integration', 'outcome' => 'Apply advanced integration techniques', 'share' => 12.5],
                            ['content' => "L'Hôpital's Rule", 'outcome' => 'Evaluate indeterminate forms using L\'Hôpital\'s Rule', 'share' => 12.5],
                            ['content' => 'Infinite series', 'outcome' => 'Determine convergence of infinite series', 'share' => 12.5],
                            ['content' => 'Power series', 'outcome' => 'Find and analyze power series', 'share' => 12.5],
                            ['content' => 'Taylor series', 'outcome' => 'Construct Taylor and Maclaurin series', 'share' => 12.5],
                            ['content' => 'Arc length and Surface area', 'outcome' => 'Calculate arc length and surface area', 'share' => 12.5],
                        ],
                        'chapters' => [
                            'Analysis' => ['Inverse functions', 'Advanced integration', "L'Hôpital's Rule", 'Infinite series', 'Power series', 'Taylor series', 'Arc length', 'Surface area'],
                        ],
                    ],
                    'Calculus of Functions of Several Variables' => [
                        'code' => 'MATH 201', 'weight' => 10, 'credits' => 4,
                        'cognitive' => 7, 'attitude' => 1, 'psychomotor' => 2,
                        'general_objective' => 'Extend single-variable calculus to functions of several variables',
                        'specific_objectives' => [
                            ['content' => 'Vector algebra', 'outcome' => 'Apply vector operations to solve geometric problems', 'share' => 14.3],
                            ['content' => 'Partial derivatives', 'outcome' => 'Compute partial derivatives of multivariable functions', 'share' => 14.3],
                            ['content' => 'Gradient and Directional derivatives', 'outcome' => 'Use gradient and directional derivatives in applications', 'share' => 14.3],
                            ['content' => 'Multiple integrals', 'outcome' => 'Evaluate double and triple integrals', 'share' => 14.3],
                            ['content' => 'Tangent planes', 'outcome' => 'Find equations of tangent planes', 'share' => 14.3],
                            ['content' => 'Lines and planes', 'outcome' => 'Describe lines and planes in 3D space', 'share' => 14.3],
                        ],
                        'chapters' => [
                            'Analysis' => ['Vector algebra', 'Lines and planes', 'Partial derivatives', 'Gradient', 'Directional derivatives', 'Multiple integrals', 'Tangent planes'],
                        ],
                    ],
                    'Calculus of Functions of Complex Variables' => [
                        'code' => 'MATH 301', 'weight' => 9, 'credits' => 4,
                        'cognitive' => 7, 'attitude' => 0, 'psychomotor' => 2,
                        'general_objective' => 'Analyze functions of complex variables and their applications',
                        'specific_objectives' => [
                            ['content' => 'Complex differentiability', 'outcome' => 'Determine differentiability of complex functions', 'share' => 12.5],
                            ['content' => 'Analytic functions', 'outcome' => 'Identify and work with analytic functions', 'share' => 12.5],
                            ['content' => 'Cauchy-Riemann equations', 'outcome' => 'Apply Cauchy-Riemann equations', 'share' => 12.5],
                            ['content' => 'Complex integration', 'outcome' => 'Evaluate complex integrals', 'share' => 12.5],
                            ['content' => 'Power series and Laurent series', 'outcome' => 'Construct power and Laurent series expansions', 'share' => 25],
                            ['content' => 'Residue theorem', 'outcome' => 'Apply the residue theorem to evaluate integrals', 'share' => 12.5],
                            ['content' => 'Möbius transformations', 'outcome' => 'Apply Möbius transformations', 'share' => 12.5],
                        ],
                        'chapters' => [
                            'Analysis' => ['Complex differentiability', 'Analytic functions', 'Cauchy-Riemann equations', 'Complex integration', 'Power series', 'Laurent series', 'Residue theorem', 'Möbius transformations'],
                        ],
                    ],
                ],
            ],
            'Numerical Analysis / Optimization' => [
                'share' => 20,
                'courses' => [
                    'Numerical Analysis I' => [
                        'code' => 'MATH 302', 'weight' => 7, 'credits' => 3,
                        'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1,
                        'general_objective' => 'Apply numerical methods for solving mathematical problems approximately',
                        'specific_objectives' => [
                            ['content' => 'Errors', 'outcome' => 'Analyze sources and propagation of numerical errors', 'share' => 14.3],
                            ['content' => 'Iterative methods', 'outcome' => 'Implement iterative methods for root finding', 'share' => 14.3],
                            ['content' => 'Linear systems', 'outcome' => 'Solve systems of linear equations numerically', 'share' => 14.3],
                            ['content' => 'Polynomial interpolation', 'outcome' => 'Construct polynomial interpolants', 'share' => 14.3],
                            ['content' => 'Numerical differentiation', 'outcome' => 'Approximate derivatives numerically', 'share' => 14.3],
                            ['content' => 'Numerical integration', 'outcome' => 'Apply numerical quadrature rules', 'share' => 14.3],
                        ],
                        'chapters' => [
                            'Numerical Analysis / Optimization' => ['Errors', 'Iterative methods', 'Linear systems', 'Polynomial interpolation', 'Numerical differentiation', 'Numerical integration', 'Programming algorithms'],
                        ],
                    ],
                    'Linear Optimization' => [
                        'code' => 'MATH 303', 'weight' => 7, 'credits' => 3,
                        'cognitive' => 5, 'attitude' => 0, 'psychomotor' => 2,
                        'general_objective' => 'Formulate and solve linear optimization problems',
                        'specific_objectives' => [
                            ['content' => 'Matrix algebra', 'outcome' => 'Apply matrix operations in optimization', 'share' => 16.7],
                            ['content' => 'Linear programming', 'outcome' => 'Formulate linear programming problems', 'share' => 16.7],
                            ['content' => 'Simplex method', 'outcome' => 'Solve LP problems using the Simplex method', 'share' => 16.7],
                            ['content' => 'Duality theory', 'outcome' => 'Analyze dual problems', 'share' => 16.7],
                            ['content' => 'Sensitivity analysis', 'outcome' => 'Perform sensitivity analysis', 'share' => 16.7],
                            ['content' => 'Transportation problems', 'outcome' => 'Solve transportation problems', 'share' => 16.7],
                        ],
                        'chapters' => [
                            'Numerical Analysis / Optimization' => ['Matrix algebra', 'Linear programming', 'Simplex method', 'Duality theory', 'Sensitivity analysis', 'Transportation problems'],
                        ],
                    ],
                    'Mathematical Modeling' => [
                        'code' => 'MATH 401', 'weight' => 6, 'credits' => 3,
                        'cognitive' => 3, 'attitude' => 1, 'psychomotor' => 2,
                        'general_objective' => 'Develop mathematical models for real-world problems',
                        'specific_objectives' => [
                            ['content' => 'Mathematical models', 'outcome' => 'Construct mathematical models for given problems', 'share' => 16.7],
                            ['content' => 'Properties of models', 'outcome' => 'Analyze properties and behavior of models', 'share' => 16.7],
                            ['content' => 'Dimensional analysis', 'outcome' => 'Apply dimensional analysis techniques', 'share' => 16.7],
                            ['content' => 'Graphical models', 'outcome' => 'Build and analyze graphical models', 'share' => 16.7],
                            ['content' => 'Stability analysis', 'outcome' => 'Perform stability analysis of models', 'share' => 16.7],
                            ['content' => 'Forecasting', 'outcome' => 'Apply forecasting methods', 'share' => 16.7],
                        ],
                        'chapters' => [
                            'Numerical Analysis / Optimization' => ['Mathematical models', 'Properties of models', 'Dimensional analysis', 'Graphical models', 'Stability analysis', 'Forecasting'],
                        ],
                    ],
                ],
            ],
            'Differential Equations' => [
                'share' => 22,
                'courses' => [
                    'Ordinary Differential Equations' => [
                        'code' => 'MATH 202', 'weight' => 9, 'credits' => 4,
                        'cognitive' => 7, 'attitude' => 0, 'psychomotor' => 2,
                        'general_objective' => 'Solve and analyze ordinary differential equations and their applications',
                        'specific_objectives' => [
                            ['content' => 'Classification of ODEs', 'outcome' => 'Classify ODEs by type and order', 'share' => 20],
                            ['content' => 'Solution methods', 'outcome' => 'Apply analytical methods to solve ODEs', 'share' => 20],
                            ['content' => 'Power series solutions', 'outcome' => 'Find power series solutions of ODEs', 'share' => 20],
                            ['content' => 'Laplace transform', 'outcome' => 'Apply Laplace transform to solve ODEs', 'share' => 20],
                            ['content' => 'Physical applications', 'outcome' => 'Model physical systems using ODEs', 'share' => 20],
                        ],
                        'chapters' => [
                            'Differential Equations' => ['Classification of ODEs', 'Solution methods', 'Power series', 'Laplace transform', 'Physical applications'],
                        ],
                    ],
                    'Partial Differential Equations' => [
                        'code' => 'MATH 304', 'weight' => 7, 'credits' => 3,
                        'cognitive' => 6, 'attitude' => 0, 'psychomotor' => 1,
                        'general_objective' => 'Solve and analyze partial differential equations for physical applications',
                        'specific_objectives' => [
                            ['content' => 'Fourier series', 'outcome' => 'Construct Fourier series expansions', 'share' => 14.3],
                            ['content' => 'PDE classification', 'outcome' => 'Classify partial differential equations', 'share' => 14.3],
                            ['content' => 'Solution of PDEs', 'outcome' => 'Apply methods to solve PDEs', 'share' => 14.3],
                            ['content' => 'Heat equation', 'outcome' => 'Solve the heat equation', 'share' => 14.3],
                            ['content' => 'Wave equation', 'outcome' => 'Solve the wave equation', 'share' => 14.3],
                            ['content' => 'Laplace equation', 'outcome' => 'Solve Laplace and Poisson equations', 'share' => 14.3],
                        ],
                        'chapters' => [
                            'Differential Equations' => ['Fourier series', 'PDE classification', 'Solution of PDEs', 'Heat equation', 'Wave equation', 'Laplace equation', 'Generalized functions'],
                        ],
                    ],
                    'Financial Mathematics I' => [
                        'code' => 'MATH 402', 'weight' => 6, 'credits' => 3,
                        'cognitive' => 3, 'attitude' => 1, 'psychomotor' => 2,
                        'general_objective' => 'Apply mathematical methods to financial modeling and analysis',
                        'specific_objectives' => [
                            ['content' => 'Basic finance', 'outcome' => 'Apply basic financial mathematics concepts', 'share' => 20],
                            ['content' => 'Financial derivatives', 'outcome' => 'Analyze financial derivatives pricing', 'share' => 20],
                            ['content' => 'Arbitrage', 'outcome' => 'Identify and apply no-arbitrage arguments', 'share' => 20],
                            ['content' => 'Portfolio processes', 'outcome' => 'Model portfolio processes', 'share' => 20],
                            ['content' => 'Expectations', 'outcome' => 'Compute expectations in financial models', 'share' => 20],
                        ],
                        'chapters' => [
                            'Differential Equations' => ['Basic finance', 'Financial derivatives', 'Arbitrage', 'Portfolio processes', 'Expectations'],
                        ],
                    ],
                ],
            ],
            'Algebra' => [
                'share' => 21,
                'courses' => [
                    'Modern Algebra I' => [
                        'code' => 'MATH 305', 'weight' => 7, 'credits' => 3,
                        'cognitive' => 6, 'attitude' => 0, 'psychomotor' => 1,
                        'general_objective' => 'Understand the algebraic structures of groups, rings and fields',
                        'specific_objectives' => [
                            ['content' => 'Groups', 'outcome' => 'Define and work with group structures', 'share' => 14.3],
                            ['content' => 'Group actions', 'outcome' => 'Apply group actions to count objects', 'share' => 14.3],
                            ['content' => 'Rings', 'outcome' => 'Define and work with ring structures', 'share' => 14.3],
                            ['content' => 'Ideals', 'outcome' => 'Identify and work with ideals', 'share' => 14.3],
                            ['content' => 'Quotient rings', 'outcome' => 'Construct and analyze quotient rings', 'share' => 14.3],
                            ['content' => 'Euclidean domains', 'outcome' => 'Apply Euclidean algorithm in domains', 'share' => 14.3],
                            ['content' => 'Field extensions', 'outcome' => 'Construct field extensions', 'share' => 14.3],
                        ],
                        'chapters' => [
                            'Algebra' => ['Groups', 'Group actions', 'Rings', 'Ideals', 'Quotient rings', 'Euclidean domains', 'Field extensions'],
                        ],
                    ],
                    'Linear Algebra I' => [
                        'code' => 'MATH 203', 'weight' => 7, 'credits' => 3,
                        'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1,
                        'general_objective' => 'Understand vector spaces, linear transformations and matrix theory',
                        'specific_objectives' => [
                            ['content' => 'Vector spaces', 'outcome' => 'Define and work with vector spaces', 'share' => 12.5],
                            ['content' => 'Matrices', 'outcome' => 'Perform matrix operations and decompositions', 'share' => 12.5],
                            ['content' => 'Systems of linear equations', 'outcome' => 'Solve systems of linear equations', 'share' => 12.5],
                            ['content' => 'Eigenvalues and eigenvectors', 'outcome' => 'Find and apply eigenvalues and eigenvectors', 'share' => 25],
                            ['content' => 'Gram-Schmidt process', 'outcome' => 'Apply Gram-Schmidt orthogonalization', 'share' => 12.5],
                            ['content' => 'Linear transformations', 'outcome' => 'Analyze linear transformations', 'share' => 25],
                        ],
                        'chapters' => [
                            'Algebra' => ['Vector spaces', 'Matrices', 'Systems of linear equations', 'Row reduction', 'Eigenvalues and eigenvectors', 'Gram-Schmidt process', 'Orthogonal basis', 'Linear transformations'],
                        ],
                    ],
                    'Number Theory' => [
                        'code' => 'MATH 403', 'weight' => 7, 'credits' => 3,
                        'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1,
                        'general_objective' => 'Study the properties of integers and number-theoretic methods',
                        'specific_objectives' => [
                            ['content' => 'Integers', 'outcome' => 'Apply properties of integers', 'share' => 12.5],
                            ['content' => 'Prime factorization', 'outcome' => 'Apply prime factorization methods', 'share' => 12.5],
                            ['content' => 'Euclidean algorithm', 'outcome' => 'Use the Euclidean algorithm', 'share' => 12.5],
                            ['content' => 'Diophantine equations', 'outcome' => 'Solve Diophantine equations', 'share' => 12.5],
                            ['content' => 'Congruence', 'outcome' => 'Work with modular arithmetic', 'share' => 12.5],
                            ['content' => 'Euler-Fermat theorem', 'outcome' => 'Apply Euler-Fermat theorem', 'share' => 12.5],
                            ['content' => 'Decimal expansions and Continued fractions', 'outcome' => 'Analyze decimal expansions and continued fractions', 'share' => 25],
                        ],
                        'chapters' => [
                            'Algebra' => ['Integers', 'Prime factorization', 'Euclidean algorithm', 'Diophantine equations', 'Congruence', 'Euler-Fermat theorem', 'Decimal expansions', 'Continued fractions'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($themes as $themeName => $themeInfo) {
            $this->seedBlueprintTheme($blueprint, $themeName, $themeInfo['share'], $themeInfo['courses'], $dept);
        }
    }
}
