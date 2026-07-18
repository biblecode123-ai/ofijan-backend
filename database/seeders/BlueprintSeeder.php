<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use Illuminate\Database\Seeder;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Blueprints...');

        $biotech = Department::where('name', 'BSc Biotechnology')->first();
        $math = Department::where('name', 'BSc Mathematics')->first();

        if ($biotech) {
            $this->seedBiotechnologyBlueprint($biotech);
        } else {
            $this->command->warn('BSc Biotechnology department not found. Run CurriculumSeeder first.');
        }

        if ($math) {
            $this->seedMathematicsBlueprint($math);
        } else {
            $this->command->warn('BSc Mathematics department not found. Run CurriculumSeeder first.');
        }

        $this->command->info('Blueprints seeded successfully.');
    }

    private function seedBiotechnologyBlueprint(Department $dept): void
    {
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
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Assess the application of microbes in industrial, agricultural and environmental biotechnology',
                        'specific_objectives' => [
                            ['content' => 'Industrial microbes isolation and improvement', 'outcome' => 'Perform microbial screening, isolation, and improvement techniques', 'share' => 33.33],
                            ['content' => 'Microbial fermentation', 'outcome' => 'Analyze the processes involved in microbial fermentation technologies', 'share' => 33.33],
                            ['content' => 'Application of microbes', 'outcome' => 'Describe the applications of microbes in industrial, agricultural and environmental biotechnology', 'share' => 33.33],
                        ],
                    ],
                    'Food Biotechnology' => [
                        'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Applying the fundamental principle and processing of food technologies',
                        'specific_objectives' => [
                            ['content' => 'Flavor and additives in food industries', 'outcome' => 'Recognize food flavor and additives in food industries', 'share' => 16.67],
                            ['content' => 'Genetically modified food', 'outcome' => 'Debate advantage and disadvantage of genetically modified foods', 'share' => 16.67],
                            ['content' => 'Animals-based foods and dairy industry', 'outcome' => 'Identify the fundamental principle and processing of meat and dairy industry', 'share' => 16.67],
                            ['content' => 'Fruits, vegetables and beverages', 'outcome' => 'Explain the fundamental principle and processing of Fruits, vegetables and beverages', 'share' => 16.67],
                            ['content' => 'Food borne disease', 'outcome' => 'Identify the factors associated with food spoilage and foodborne diseases', 'share' => 16.67],
                            ['content' => 'Food safety and security', 'outcome' => 'Apply food safety and security principles and practices', 'share' => 16.67],
                        ],
                    ],
                    'Industrial Biotechnology' => [
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Apply the principles of biotechnology industries to develop bio-based products',
                        'specific_objectives' => [
                            ['content' => 'Industrial Microbial growth', 'outcome' => 'Describe growth of microorganism in industrial setting', 'share' => 25],
                            ['content' => 'Bioreactor and Fermentation process', 'outcome' => 'Choose different types of bioreactor and process for bio based product formation', 'share' => 25],
                            ['content' => 'Downstream processing', 'outcome' => 'Perform product formation, purification and recovery processes and technologies', 'share' => 25],
                            ['content' => 'Microbial industrial products', 'outcome' => 'Comprehend the applications of microbes for the production of different biotechnologically valuable products', 'share' => 25],
                        ],
                    ],
                    'Enzyme Technology' => [
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Apply the process of enzyme production and their wide application for different commercial products',
                        'specific_objectives' => [
                            ['content' => 'Biocatalysts', 'outcome' => 'Discuss the basics of enzyme properties, nomenclatures and classifications', 'share' => 16.67],
                            ['content' => 'Enzyme mechanism and kinetics', 'outcome' => 'Perform a biochemical calculation for enzyme kinetics', 'share' => 16.67],
                            ['content' => 'Enzyme production', 'outcome' => 'Describe enzymes production, purification and recovery', 'share' => 16.67],
                            ['content' => 'Enzyme Immobilization', 'outcome' => 'Perform methods of enzyme immobilization', 'share' => 16.67],
                            ['content' => 'Enzyme engineering', 'outcome' => 'Explain methods of enzyme engineering', 'share' => 16.67],
                            ['content' => 'Application of Enzymes', 'outcome' => 'Discuss various application of enzymes in different industrial processes', 'share' => 16.67],
                        ],
                    ],
                ],
            ],
            'Agricultural Biotechnology' => [
                'share' => 19.2,
                'courses' => [
                    'Plant Biotechnology' => [
                        'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Understanding gene transfer, cloning, Crop improvement technology and GMO',
                        'specific_objectives' => [
                            ['content' => 'Gene Cloning and transfer', 'outcome' => 'Articulate Agrobacterium-mediated transformation', 'share' => 20],
                            ['content' => 'Transplastomics and its importance', 'outcome' => 'Explain the concepts of transcriptomics', 'share' => 20],
                            ['content' => 'Marker assisted Selection analysis', 'outcome' => 'Analyze Marker assisted selection procedures', 'share' => 20],
                            ['content' => 'Crop improvement technology', 'outcome' => 'Discuss Gene silencing by RNAi and Virus induced gene silencing', 'share' => 20],
                            ['content' => 'Genetic engineering in plant', 'outcome' => 'Apply techniques in genetic engineering processes', 'share' => 20],
                        ],
                    ],
                    'Animal Biotechnology' => [
                        'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Assess fertilization and Embryogenesis, cell culture techniques and genetic engineering in animals',
                        'specific_objectives' => [
                            ['content' => 'Fertilization and Embryogenesis in animals', 'outcome' => 'Internalize fertilization and Embryogenesis', 'share' => 33.33],
                            ['content' => 'Animal cells and tissue culture', 'outcome' => 'Perform the animal cell culture techniques', 'share' => 33.33],
                            ['content' => 'Genetic engineering in animals', 'outcome' => 'Illustrate the principles of genetic engineering in animals', 'share' => 33.33],
                        ],
                    ],
                    'Plant Cell and Tissue Culture' => [
                        'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Understand the formulation and combination of media for the growth of different culture',
                        'specific_objectives' => [
                            ['content' => 'Plant tissue culture media', 'outcome' => 'Formulate different combinations of media for the growth of plant cell', 'share' => 33.33],
                            ['content' => 'Plant growth hormones', 'outcome' => 'Manipulate application and function of the growth hormones', 'share' => 33.33],
                            ['content' => 'Plant production from haploid material, somatic embryogenesis and meristem culture', 'outcome' => 'Precise handling of plant production techniques', 'share' => 33.33],
                        ],
                    ],
                ],
            ],
            'Basic Biotechnology' => [
                'share' => 16.5,
                'courses' => [
                    'Molecular Biology' => [
                        'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Know the central dogma of molecular biology - DNA replication, transcription and translation processes',
                        'specific_objectives' => [
                            ['content' => 'Structure and function of nucleic acids', 'outcome' => 'Explain the structure of nucleic acids', 'share' => 20],
                            ['content' => 'DNA replication', 'outcome' => 'Describe mechanism of DNA replication', 'share' => 20],
                            ['content' => 'Gene expression', 'outcome' => 'Illustrate mechanism of transcription and translation in prokaryotes and eukaryotes', 'share' => 20],
                            ['content' => 'Regulation of gene expression', 'outcome' => 'Recognize mechanism of gene regulation in prokaryotes and eukaryotes', 'share' => 20],
                            ['content' => 'Mutation and repair mechanism', 'outcome' => 'Categorize types of mutation and repair mechanisms', 'share' => 20],
                        ],
                    ],
                    'Techniques in Molecular Biology' => [
                        'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Acquire the basic skills in molecular biology',
                        'specific_objectives' => [
                            ['content' => 'Safety, precaution and handling of laboratory equipment', 'outcome' => 'Exercise the basic skills involved in handling biotechnological laboratory activities', 'share' => 33.33],
                            ['content' => 'Basic laboratory techniques in molecular biology', 'outcome' => 'Conduct the basic molecular biology and biotechnology techniques', 'share' => 33.33],
                            ['content' => 'Sequencing methods', 'outcome' => 'Identify different sequencing techniques', 'share' => 33.33],
                        ],
                    ],
                ],
            ],
            'Medical Biotechnology' => [
                'share' => 14.7,
                'courses' => [
                    'Medical Biotechnology' => [
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'To understand overall application of medical biotechnology in treatment of diseases',
                        'specific_objectives' => [
                            ['content' => 'Cancer biology and genetics', 'outcome' => 'Describe about cancer, its types and treatment', 'share' => 20],
                            ['content' => 'Disease diagnosis', 'outcome' => 'Analyze applications of medical biotechnology in disease diagnosis', 'share' => 20],
                            ['content' => 'Simple Proteins and Therapeutic Agents and Disease treatment', 'outcome' => 'Appreciate the applications of proteins as therapeutic agents', 'share' => 20],
                            ['content' => 'Hybridoma technology', 'outcome' => 'Articulate the production of monoclonal Antibody', 'share' => 20],
                            ['content' => 'Stem cell technology', 'outcome' => 'Internalize stem cell, gene therapy', 'share' => 20],
                        ],
                    ],
                    'Immunology and Immunotechnology' => [
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Know the basic principles of immunology and immunotechnology',
                        'specific_objectives' => [
                            ['content' => 'Cell and organ of the immune system', 'outcome' => 'Describe the structure and function of each cell and organ of the immune system', 'share' => 20],
                            ['content' => 'Types of immunity', 'outcome' => 'Compare and contrast different types of immunity', 'share' => 20],
                            ['content' => 'Complement system and antigen antibody interaction', 'outcome' => 'Explain the complement system and antigen antibody interaction', 'share' => 20],
                            ['content' => 'Immunological techniques', 'outcome' => 'Perform different immunological techniques', 'share' => 20],
                            ['content' => 'Immunization', 'outcome' => 'Appreciate the benefit of immunization', 'share' => 20],
                        ],
                    ],
                ],
            ],
            'Environmental Biotechnology' => [
                'share' => 12.8,
                'courses' => [
                    'Environmental Biotechnology' => [
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Know the methods used for removal of pollutants and wastes from the environment using biological methods',
                        'specific_objectives' => [
                            ['content' => 'Environmental Pollution and pollution control method', 'outcome' => 'Identify types of pollution and pollution control methods', 'share' => 16.67],
                            ['content' => 'Waste and waste management', 'outcome' => 'List types of waste and waste management techniques', 'share' => 16.67],
                            ['content' => 'Biological wastewater treatment', 'outcome' => 'Express the process of biological wastewater treatment method', 'share' => 16.67],
                            ['content' => 'Bioremediation', 'outcome' => 'Perform different types of bioremediation process', 'share' => 16.67],
                            ['content' => 'Biological Remediation Processes for heavy metal pollutants in wastewater', 'outcome' => 'Explain heavy metal pollutant removal methods', 'share' => 16.67],
                            ['content' => 'Vermitechnology', 'outcome' => 'Justify the role of vermitechnology in environmental cleaning process', 'share' => 16.67],
                        ],
                    ],
                    'Biosafety and Intellectual Property Rights' => [
                        'weight' => 5.26, 'credits' => 2,
                        'general_objective' => 'Understand environmental problems posed by human and natural phenomena',
                        'specific_objectives' => [
                            ['content' => 'Principles of risk and Risk management', 'outcome' => 'Perceive types of risk and method of management of risks', 'share' => 25],
                            ['content' => 'Biosafety Issues/Concerns Worldwide', 'outcome' => 'Recall areas of public concern in biotechnology', 'share' => 25],
                            ['content' => 'Analysis and Building of Biosafety Regulatory Framework', 'outcome' => 'Sense biosafety issues of biotechnology', 'share' => 25],
                            ['content' => 'Genetically Modified Organisms (GMOs) and biosafety policy', 'outcome' => 'Debate the impact of GMO and biosafety issues', 'share' => 25],
                        ],
                    ],
                ],
            ],
            'Genomics and Bioinformatics' => [
                'share' => 11.9,
                'courses' => [
                    'Genetic Engineering' => [
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Understand what genetic engineering is and its application in various discipline',
                        'specific_objectives' => [
                            ['content' => 'Vectors in Recombinant DNA Technology', 'outcome' => 'List different types of vectors in genetic engineering', 'share' => 16.67],
                            ['content' => 'Enzymes in Genetic Engineering and their Mechanism of Action', 'outcome' => 'Explain the applications of enzymes in genetic engineering', 'share' => 16.67],
                            ['content' => 'Nucleic acid hybridization and amplification', 'outcome' => 'Discuss types of nucleic acid hybridization techniques', 'share' => 16.67],
                            ['content' => 'Construction of DNA libraries', 'outcome' => 'Describe types of DNA library', 'share' => 16.67],
                            ['content' => 'Transgenic Science and Genetic improvement', 'outcome' => 'Recognize the application of transgenic science in genetic improvement', 'share' => 16.67],
                            ['content' => 'Gene Therapy, Introduction and Methods', 'outcome' => 'Explain the gene therapy methods', 'share' => 16.67],
                        ],
                    ],
                    'Bioinformatics' => [
                        'weight' => 7.89, 'credits' => 3,
                        'general_objective' => 'Know molecular data analysis and tools',
                        'specific_objectives' => [
                            ['content' => 'Biological database and methods of information retrieval from biological database', 'outcome' => 'List different types of biological databases for information retrieval', 'share' => 16.67],
                            ['content' => 'Sequence alignment', 'outcome' => 'Compare and contrast pairwise and multiple alignment', 'share' => 16.67],
                            ['content' => 'Sequence-based database similarity searching', 'outcome' => 'Perform nucleic acid and protein sequence alignment and analyze the results', 'share' => 16.67],
                            ['content' => 'Methods of phylogenetic analysis', 'outcome' => 'Construct phylogenetic tree using distance and character based approaches', 'share' => 16.67],
                            ['content' => 'Protein structure prediction and primer designing', 'outcome' => 'Design different types of primers and probes', 'share' => 16.67],
                            ['content' => '3D structure of proteins', 'outcome' => 'Identify the 3D structure of a protein', 'share' => 16.67],
                        ],
                    ],
                ],
            ],
        ];

        $courses = Course::whereHas('departments', fn ($q) => $q->where('departments.id', $dept->id))->get();

        foreach ($themes as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $courseInfo) {
                $course = $courses->firstWhere('name', $courseName);
                if (!$course) {
                    $this->command->warn("    Course not found: {$courseName}");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    [
                        'weight_percentage' => $courseInfo['weight'],
                        'credit_hours' => $courseInfo['credits'],
                        'general_objective' => $courseInfo['general_objective'],
                        'specific_objectives' => $courseInfo['specific_objectives'],
                    ]
                );

                $cognitive = rand(12, 20);
                $attitude = rand(3, 8);
                $psychomotor = rand(2, 5);

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $cognitive,
                        'attitude_items' => $attitude,
                        'psychomotor_items' => $psychomotor,
                        'total_items' => $cognitive + $attitude + $psychomotor,
                    ]
                );

                $this->command->info("    [{$themeName}] {$courseName}: {$courseInfo['credits']}cr {$courseInfo['weight']}%");
            }
        }
    }

    private function seedMathematicsBlueprint(Department $dept): void
    {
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
                    'Calculus I' => ['weight' => 9, 'credits' => 4, 'cognitive' => 6, 'attitude' => 1, 'psychomotor' => 2],
                    'Calculus II' => ['weight' => 9, 'credits' => 4, 'cognitive' => 5, 'attitude' => 2, 'psychomotor' => 2],
                    'Calculus of Functions of Complex Variables' => ['weight' => 9, 'credits' => 4, 'cognitive' => 7, 'attitude' => 0, 'psychomotor' => 2],
                    'Calculus of Functions of Several Variables' => ['weight' => 10, 'credits' => 4, 'cognitive' => 7, 'attitude' => 1, 'psychomotor' => 2],
                ],
            ],
            'Numerical Analysis / Optimization' => [
                'share' => 20,
                'courses' => [
                    'Numerical Analysis I' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1],
                    'Linear Optimization' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 0, 'psychomotor' => 2],
                    'Mathematical Modeling' => ['weight' => 6, 'credits' => 3, 'cognitive' => 3, 'attitude' => 1, 'psychomotor' => 2],
                ],
            ],
            'Differential Equations' => [
                'share' => 22,
                'courses' => [
                    'Ordinary Differential Equations' => ['weight' => 9, 'credits' => 4, 'cognitive' => 7, 'attitude' => 0, 'psychomotor' => 2],
                    'Partial Differential Equations' => ['weight' => 7, 'credits' => 3, 'cognitive' => 6, 'attitude' => 0, 'psychomotor' => 1],
                    'Financial Mathematics I' => ['weight' => 6, 'credits' => 3, 'cognitive' => 3, 'attitude' => 1, 'psychomotor' => 2],
                ],
            ],
            'Algebra' => [
                'share' => 21,
                'courses' => [
                    'Modern Algebra I' => ['weight' => 7, 'credits' => 3, 'cognitive' => 6, 'attitude' => 0, 'psychomotor' => 1],
                    'Linear Algebra I' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1],
                    'Number Theory' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1],
                ],
            ],
        ];

        $courses = Course::whereHas('departments', fn ($q) => $q->where('departments.id', $dept->id))->get();

        foreach ($themes as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $courseInfo) {
                $course = $courses->firstWhere('name', $courseName);
                if (!$course) {
                    $this->command->warn("    Course not found: {$courseName}");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    [
                        'weight_percentage' => $courseInfo['weight'],
                        'credit_hours' => $courseInfo['credits'],
                    ]
                );

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $courseInfo['cognitive'],
                        'attitude_items' => $courseInfo['attitude'],
                        'psychomotor_items' => $courseInfo['psychomotor'],
                        'total_items' => $courseInfo['cognitive'] + $courseInfo['attitude'] + $courseInfo['psychomotor'],
                    ]
                );

                $total = $courseInfo['cognitive'] + $courseInfo['attitude'] + $courseInfo['psychomotor'];
                $this->command->info("    [{$themeName}] {$courseName}: {$courseInfo['credits']}cr {$courseInfo['weight']}% ({$courseInfo['cognitive']}C + {$courseInfo['attitude']}A + {$courseInfo['psychomotor']}P = {$total})");
            }
        }
    }

    private function seedThemes(int $blueprintId, int $departmentId, array $themesData): void
    {
        $courses = Course::whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId))->get();

        foreach ($themesData as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprintId, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $weight) {
                $course = $courses->firstWhere('name', $courseName);
                if (!$course) {
                    $this->command->warn("    Course not found: {$courseName}");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    ['weight_percentage' => $weight]
                );

                $cognitive = rand(12, 20);
                $attitude = rand(3, 8);
                $psychomotor = rand(2, 5);

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $cognitive,
                        'attitude_items' => $attitude,
                        'psychomotor_items' => $psychomotor,
                        'total_items' => $cognitive + $attitude + $psychomotor,
                    ]
                );

                $this->command->info("    [{$themeName}] {$courseName}: {$weight}% ({$cognitive}C + {$attitude}A + {$psychomotor}P = " . ($cognitive + $attitude + $psychomotor) . " items)");
            }
        }
    }
}
