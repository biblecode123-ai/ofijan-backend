<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\College;
use App\Models\Department;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Biotechnology & Mathematics curriculum...');

        $college = College::firstOrCreate(['name' => 'Natural & Computational Sciences']);

        $this->seedBiotechnology($college->id);
        $this->seedMathematics($college->id);

        $this->command->info('Curriculum seeding complete.');
    }

    private function seedBiotechnology(int $collegeId): void
    {
        $dept = Department::updateOrCreate(
            ['name' => 'BSc Biotechnology'],
            ['abbreviation' => 'Biotech', 'college_id' => $collegeId]
        );

        $courses = [
            'Microbial Biotechnology' => [
                'code' => 'BTEC 301',
                'chapters' => [
                    'Industrial Microbial Isolation and Improvement' => [
                        'Industrial microbes isolation and improvement',
                        'Isolation techniques of industrial microorganisms',
                        'Screening of industrial microorganisms',
                        'Microbial strain selection',
                        'Microbial strain improvement',
                    ],
                    'Microbial Fermentation' => [
                        'Introduction to fermentation',
                        'Fermentation principles',
                        'Batch fermentation',
                        'Continuous fermentation',
                        'Fed-batch fermentation',
                        'Fermentation parameters',
                    ],
                    'Application of Microorganisms' => [
                        'Industrial applications of microorganisms',
                        'Microorganisms in food production',
                        'Microorganisms in pharmaceutical production',
                        'Microorganisms in agriculture',
                    ],
                ],
            ],
            'Food Biotechnology' => [
                'code' => 'BTEC 302',
                'chapters' => [
                    'Food Ingredients and Additives' => [
                        'Flavor compounds',
                        'Food coloring agents',
                        'Food preservatives',
                    ],
                    'Genetically Modified Food' => [
                        'Introduction to GM foods',
                        'Genetic modification techniques',
                        'Benefits and risks of GM foods',
                    ],
                    'Animal Based Foods and Dairy Industry' => [
                        'Milk biotechnology',
                        'Dairy fermentation',
                        'Cheese production',
                    ],
                    'Fruits, Vegetables and Beverages' => [
                        'Fruit processing biotechnology',
                        'Vegetable preservation',
                    ],
                    'Food Safety and Security' => [
                        'Food borne microorganisms',
                        'Food contamination',
                        'Food preservation methods',
                    ],
                ],
            ],
            'Industrial Biotechnology' => [
                'code' => 'BTEC 303',
                'chapters' => [
                    'Industrial Microbial Growth' => [
                        'Microbial growth kinetics',
                        'Growth phases',
                    ],
                    'Bioreactor and Fermentation Process' => [
                        'Bioreactor design',
                        'Types of bioreactors',
                    ],
                    'Downstream Processing' => [
                        'Product recovery',
                        'Filtration',
                    ],
                    'Microbial Industrial Products' => [
                        'Antibiotics production',
                        'Organic acids production',
                    ],
                ],
            ],
            'Enzyme Technology' => [
                'code' => 'BTEC 304',
                'chapters' => [
                    'Biocatalysts' => [
                        'Introduction to enzymes',
                        'Enzyme classification',
                    ],
                    'Enzyme Mechanism and Kinetics' => [
                        'Enzyme structure',
                        'Michaelis-Menten kinetics',
                    ],
                    'Enzyme Production' => [
                        'Microbial enzyme production',
                    ],
                    'Enzyme Immobilization' => [
                        'Immobilization techniques',
                    ],
                    'Enzyme Engineering' => [
                        'Protein engineering',
                    ],
                ],
            ],
            'Plant Biotechnology' => [
                'code' => 'BTEC 401',
                'chapters' => [
                    'Agricultural Biotechnology' => [
                        'Gene cloning and transfer',
                        'Transplastomics and its importance',
                        'Marker assisted selection',
                        'Crop improvement technology',
                        'Genetic engineering in plants',
                    ],
                ],
            ],
            'Animal Biotechnology' => [
                'code' => 'BTEC 402',
                'chapters' => [
                    'Agricultural Biotechnology' => [
                        'Fertilization and embryogenesis',
                        'Animal cells and tissue culture',
                        'Genetic engineering in animals',
                    ],
                ],
            ],
            'Plant Cell and Tissue Culture' => [
                'code' => 'BTEC 403',
                'chapters' => [
                    'Agricultural Biotechnology' => [
                        'Plant tissue culture media',
                        'Plant growth hormones',
                        'Plant production from haploid material',
                        'Somatic embryogenesis',
                        'Meristem culture',
                    ],
                ],
            ],
            'Molecular Biology' => [
                'code' => 'BTEC 201',
                'chapters' => [
                    'Basic Biotechnology' => [
                        'Structure and function of nucleic acids',
                        'DNA replication',
                        'Gene expression',
                        'Regulation of gene expression',
                        'Mutation and repair mechanism',
                    ],
                ],
            ],
            'Techniques in Molecular Biology' => [
                'code' => 'BTEC 202',
                'chapters' => [
                    'Basic Biotechnology' => [
                        'Safety, precaution and handling of laboratory equipment',
                        'Basic laboratory techniques in molecular biology',
                        'Sequencing methods',
                    ],
                ],
            ],
            'Medical Biotechnology' => [
                'code' => 'BTEC 501',
                'chapters' => [
                    'Medical Biotechnology' => [
                        'Cancer biology and genetics',
                        'Disease diagnosis',
                        'Simple proteins and therapeutic agents',
                        'Hybridoma technology',
                        'Stem cell technology',
                    ],
                ],
            ],
            'Immunology and Immunotechnology' => [
                'code' => 'BTEC 502',
                'chapters' => [
                    'Medical Biotechnology' => [
                        'Cell and organ of the immune system',
                        'Types of immunity',
                        'Complement system and antigen-antibody interaction',
                        'Immunological techniques',
                        'Immunization',
                    ],
                ],
            ],
            'Environmental Biotechnology' => [
                'code' => 'BTEC 601',
                'chapters' => [
                    'Environmental Biotechnology' => [
                        'Environmental pollution and pollution control methods',
                        'Waste and waste management',
                        'Biological wastewater treatment',
                        'Bioremediation',
                        'Biological remediation for heavy metal pollutants',
                        'Vermitechnology',
                    ],
                ],
            ],
            'Biosafety and Intellectual Property Rights' => [
                'code' => 'BTEC 602',
                'chapters' => [
                    'Environmental Biotechnology' => [
                        'Principles of risk and risk management',
                        'Biosafety issues worldwide',
                        'Biosafety regulatory framework',
                        'Genetically modified organisms (GMOs) and biosafety policy',
                    ],
                ],
            ],
            'Genetic Engineering' => [
                'code' => 'BTEC 404',
                'chapters' => [
                    'Genomics and Bioinformatics' => [
                        'Vectors in recombinant DNA technology',
                        'Enzymes in genetic engineering',
                        'Nucleic acid hybridization and amplification',
                        'Construction of DNA libraries',
                        'Transgenic science and genetic improvement',
                        'Gene therapy',
                    ],
                ],
            ],
            'Bioinformatics' => [
                'code' => 'BTEC 405',
                'chapters' => [
                    'Genomics and Bioinformatics' => [
                        'Biological databases',
                        'Sequence alignment',
                        'Sequence-based database searching',
                        'Methods of phylogenetic analysis',
                        'Protein structure prediction',
                        'Primer and probe designing',
                    ],
                ],
            ],
        ];

        $this->seedCourses($dept->id, $courses);
    }

    private function seedMathematics(int $collegeId): void
    {
        $dept = Department::updateOrCreate(
            ['name' => 'BSc Mathematics'],
            ['abbreviation' => 'Math', 'college_id' => $collegeId]
        );

        $courses = [
            'Calculus I' => [
                'code' => 'MATH 101',
                'chapters' => [
                    'Analysis' => [
                        'Limits',
                        'Continuity',
                        'Derivatives',
                        'Applications of derivatives',
                        'Integration',
                        'Applications of integration',
                    ],
                ],
            ],
            'Calculus II' => [
                'code' => 'MATH 102',
                'chapters' => [
                    'Analysis' => [
                        'Inverse functions',
                        'Advanced integration',
                        "L'Hôpital's Rule",
                        'Infinite series',
                        'Power series',
                        'Taylor series',
                        'Arc length',
                        'Surface area',
                    ],
                ],
            ],
            'Calculus of Functions of Several Variables' => [
                'code' => 'MATH 201',
                'chapters' => [
                    'Analysis' => [
                        'Vector algebra',
                        'Lines and planes',
                        'Partial derivatives',
                        'Gradient',
                        'Directional derivatives',
                        'Multiple integrals',
                        'Tangent planes',
                    ],
                ],
            ],
            'Calculus of Functions of Complex Variables' => [
                'code' => 'MATH 301',
                'chapters' => [
                    'Analysis' => [
                        'Complex differentiability',
                        'Analytic functions',
                        'Cauchy-Riemann equations',
                        'Complex integration',
                        'Power series',
                        'Laurent series',
                        'Residue theorem',
                        'Möbius transformations',
                    ],
                ],
            ],
            'Numerical Analysis I' => [
                'code' => 'MATH 302',
                'chapters' => [
                    'Numerical Analysis / Optimization' => [
                        'Errors',
                        'Iterative methods',
                        'Linear systems',
                        'Polynomial interpolation',
                        'Numerical differentiation',
                        'Numerical integration',
                        'Programming algorithms',
                    ],
                ],
            ],
            'Linear Optimization' => [
                'code' => 'MATH 303',
                'chapters' => [
                    'Numerical Analysis / Optimization' => [
                        'Matrix algebra',
                        'Linear programming',
                        'Simplex method',
                        'Duality theory',
                        'Sensitivity analysis',
                        'Transportation problems',
                    ],
                ],
            ],
            'Mathematical Modeling' => [
                'code' => 'MATH 401',
                'chapters' => [
                    'Numerical Analysis / Optimization' => [
                        'Mathematical models',
                        'Properties of models',
                        'Dimensional analysis',
                        'Graphical models',
                        'Stability analysis',
                        'Forecasting',
                    ],
                ],
            ],
            'Ordinary Differential Equations' => [
                'code' => 'MATH 202',
                'chapters' => [
                    'Differential Equations' => [
                        'Classification of ODEs',
                        'Solution methods',
                        'Power series',
                        'Laplace transform',
                        'Physical applications',
                    ],
                ],
            ],
            'Partial Differential Equations' => [
                'code' => 'MATH 304',
                'chapters' => [
                    'Differential Equations' => [
                        'Fourier series',
                        'PDE classification',
                        'Solution of PDEs',
                        'Heat equation',
                        'Wave equation',
                        'Laplace equation',
                        'Generalized functions',
                    ],
                ],
            ],
            'Financial Mathematics I' => [
                'code' => 'MATH 402',
                'chapters' => [
                    'Differential Equations' => [
                        'Basic finance',
                        'Financial derivatives',
                        'Arbitrage',
                        'Portfolio processes',
                        'Expectations',
                    ],
                ],
            ],
            'Modern Algebra I' => [
                'code' => 'MATH 305',
                'chapters' => [
                    'Algebra' => [
                        'Groups',
                        'Group actions',
                        'Rings',
                        'Ideals',
                        'Quotient rings',
                        'Euclidean domains',
                        'Field extensions',
                    ],
                ],
            ],
            'Linear Algebra I' => [
                'code' => 'MATH 203',
                'chapters' => [
                    'Algebra' => [
                        'Vector spaces',
                        'Matrices',
                        'Systems of linear equations',
                        'Row reduction',
                        'Eigenvalues and eigenvectors',
                        'Gram-Schmidt process',
                        'Orthogonal basis',
                        'Linear transformations',
                    ],
                ],
            ],
            'Number Theory' => [
                'code' => 'MATH 403',
                'chapters' => [
                    'Algebra' => [
                        'Integers',
                        'Prime factorization',
                        'Euclidean algorithm',
                        'Diophantine equations',
                        'Congruence',
                        'Euler-Fermat theorem',
                        'Decimal expansions',
                        'Continued fractions',
                    ],
                ],
            ],
        ];

        $this->seedCourses($dept->id, $courses);
    }

    private function seedCourses(int $departmentId, array $coursesData): void
    {
        foreach ($coursesData as $courseName => $courseInfo) {
            $course = Course::updateOrCreate(
                ['name' => $courseName],
                [
                    'code' => $courseInfo['code'],
                    'credit_hours' => 3,
                    'is_active' => true,
                ]
            );

            DB::table('course_department')->updateOrInsert(
                ['course_id' => $course->id, 'department_id' => $departmentId],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $chapterOrder = 0;
            foreach ($courseInfo['chapters'] as $chapterName => $topics) {
                $chapter = Chapter::updateOrCreate(
                    ['course_id' => $course->id, 'name' => $chapterName],
                    [
                        'order_index' => $chapterOrder++,
                        'is_active' => true,
                    ]
                );

                $topicOrder = 0;
                foreach ($topics as $topicName) {
                    Topic::updateOrCreate(
                        ['chapter_id' => $chapter->id, 'topic_name' => $topicName],
                        [
                            'is_active' => true,
                        ]
                    );
                    $topicOrder++;
                }

                $this->command->info("  [{$courseName}] Chapter: {$chapterName} ({$topicOrder} topics)");
            }
        }
    }
}
