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
                    'Gene Cloning and Transfer' => [
                        'Principles of gene cloning',
                        'Gene transfer methods',
                        'Agrobacterium-mediated transformation',
                        'Direct gene transfer methods',
                    ],
                    'Transplastomics' => [
                        'Chloroplast genome engineering',
                        'Importance of transplastomics',
                    ],
                    'Marker Assisted Selection' => [
                        'Molecular markers',
                        'Marker-assisted breeding',
                    ],
                    'Crop Improvement Technology' => [
                        'Conventional crop improvement',
                        'Biotechnology in crop improvement',
                    ],
                    'Genetic Engineering in Plants' => [
                        'Transgenic plants',
                        'Applications of plant genetic engineering',
                    ],
                ],
            ],
            'Animal Biotechnology' => [
                'code' => 'BTEC 402',
                'chapters' => [
                    'Fertilization and Embryogenesis' => [
                        'Fertilization process',
                        'Embryonic development',
                    ],
                    'Animal Cell and Tissue Culture' => [
                        'Animal cell culture techniques',
                        'Tissue culture applications',
                    ],
                    'Genetic Engineering in Animals' => [
                        'Transgenic animals',
                        'Applications in livestock improvement',
                    ],
                ],
            ],
            'Plant Cell and Tissue Culture' => [
                'code' => 'BTEC 403',
                'chapters' => [
                    'Plant Tissue Culture Media' => [
                        'Composition of culture media',
                        'Media preparation',
                    ],
                    'Plant Growth Hormones' => [
                        'Auxins',
                        'Cytokinins',
                        'Gibberellins',
                    ],
                    'Plant Production from Haploid Material' => [
                        'Anther culture',
                        'Haploid plant production',
                    ],
                    'Somatic Embryogenesis' => [
                        'Somatic embryo induction',
                        'Plant regeneration',
                    ],
                    'Meristem Culture' => [
                        'Virus-free plant production',
                        'Micropropagation',
                    ],
                ],
            ],
            'Molecular Biology' => [
                'code' => 'BTEC 201',
                'chapters' => [
                    'Structure and Function of Nucleic Acids' => [
                        'DNA structure',
                        'RNA structure',
                        'Functions of nucleic acids',
                    ],
                    'DNA Replication' => [
                        'Replication mechanism',
                        'DNA polymerases',
                    ],
                    'Gene Expression' => [
                        'Transcription',
                        'Translation',
                    ],
                    'Regulation of Gene Expression' => [
                        'Prokaryotic gene regulation',
                        'Eukaryotic gene regulation',
                    ],
                    'Mutation and Repair Mechanism' => [
                        'Types of mutations',
                        'DNA repair mechanisms',
                    ],
                ],
            ],
            'Techniques in Molecular Biology' => [
                'code' => 'BTEC 202',
                'chapters' => [
                    'Laboratory Safety' => [
                        'Laboratory safety rules',
                        'Handling laboratory equipment',
                    ],
                    'Basic Laboratory Techniques' => [
                        'DNA extraction',
                        'PCR techniques',
                    ],
                    'Sequencing Methods' => [
                        'Sanger sequencing',
                        'Next-generation sequencing',
                    ],
                ],
            ],
            'Medical Biotechnology' => [
                'code' => 'BTEC 501',
                'chapters' => [
                    'Cancer Biology and Genetics' => [
                        'Molecular basis of cancer',
                        'Oncogenes and tumor suppressor genes',
                    ],
                    'Disease Diagnosis' => [
                        'Molecular diagnostic methods',
                        'Biomarkers',
                    ],
                    'Therapeutic Proteins' => [
                        'Recombinant proteins',
                        'Biopharmaceuticals',
                    ],
                    'Hybridoma Technology' => [
                        'Monoclonal antibody production',
                    ],
                    'Stem Cell Technology' => [
                        'Types of stem cells',
                        'Medical applications',
                    ],
                ],
            ],
            'Immunology and Immunotechnology' => [
                'code' => 'BTEC 502',
                'chapters' => [
                    'Immune System' => [
                        'Cells of the immune system',
                        'Lymphoid organs',
                    ],
                    'Types of Immunity' => [
                        'Innate immunity',
                        'Adaptive immunity',
                    ],
                    'Antigen-Antibody Interaction' => [
                        'Antigen recognition',
                        'Complement system',
                    ],
                    'Immunological Techniques' => [
                        'ELISA',
                        'Western blot',
                    ],
                    'Immunization' => [
                        'Vaccines',
                        'Immunization schedules',
                    ],
                ],
            ],
            'Environmental Biotechnology' => [
                'code' => 'BTEC 601',
                'chapters' => [
                    'Environmental Pollution' => [
                        'Types of pollution',
                        'Pollution control methods',
                    ],
                    'Waste Management' => [
                        'Solid waste management',
                        'Hazardous waste treatment',
                    ],
                    'Biological Wastewater Treatment' => [
                        'Activated sludge process',
                        'Anaerobic digestion',
                    ],
                    'Bioremediation' => [
                        'Principles of bioremediation',
                        'Oil spill remediation',
                    ],
                    'Heavy Metal Bioremediation' => [
                        'Microbial remediation',
                    ],
                    'Vermitechnology' => [
                        'Vermicomposting',
                    ],
                ],
            ],
            'Biosafety and Intellectual Property Rights' => [
                'code' => 'BTEC 602',
                'chapters' => [
                    'Risk Management' => [
                        'Principles of biosafety',
                        'Risk assessment',
                    ],
                    'Global Biosafety Issues' => [
                        'International biosafety protocols',
                    ],
                    'Regulatory Framework' => [
                        'National biosafety regulations',
                    ],
                    'GMOs and Biosafety Policy' => [
                        'GMO risk management',
                        'Biosafety legislation',
                    ],
                ],
            ],
            'Genetic Engineering' => [
                'code' => 'BTEC 404',
                'chapters' => [
                    'Recombinant DNA Technology' => [
                        'Cloning vectors',
                        'Plasmid vectors',
                    ],
                    'Enzymes in Genetic Engineering' => [
                        'Restriction enzymes',
                        'DNA ligase',
                    ],
                    'Nucleic Acid Amplification' => [
                        'PCR',
                        'DNA hybridization',
                    ],
                    'DNA Libraries' => [
                        'Genomic libraries',
                        'cDNA libraries',
                    ],
                    'Transgenic Science' => [
                        'Production of transgenic organisms',
                    ],
                    'Gene Therapy' => [
                        'Somatic gene therapy',
                    ],
                ],
            ],
            'Bioinformatics' => [
                'code' => 'BTEC 405',
                'chapters' => [
                    'Biological Databases' => [
                        'NCBI database',
                        'EMBL database',
                    ],
                    'Sequence Alignment' => [
                        'Pairwise alignment',
                        'Multiple sequence alignment',
                    ],
                    'Database Searching' => [
                        'BLAST',
                    ],
                    'Phylogenetic Analysis' => [
                        'Phylogenetic tree construction',
                    ],
                    'Protein Structure Prediction' => [
                        'Protein modeling',
                    ],
                    'Primer and Probe Design' => [
                        'PCR primer design',
                        'Probe design for molecular diagnostics',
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
