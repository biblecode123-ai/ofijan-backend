<?php

namespace Database\Seeders;

use App\Models\University;
use App\Models\UniversityProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Additive, source-backed university-program catalogue.
 *
 * This seeder is intentionally separate from UniversityImportService:
 * the import endpoint replaces a submitted program list, while this seeder
 * must never remove existing programs that are not present in its dataset.
 *
 * Run:
 *   php artisan db:seed --class=UniversityProgramsSeeder
 *
 * Sources are recorded beside each institution in the data file. Only fields
 * explicitly published by the institution are populated; unknown durations,
 * study modes, admission rules and campus assignments remain null.
 */
class UniversityProgramsSeeder extends Seeder
{
    public function run(): void
    {
        $created = 0;
        $updated = 0;
        $skippedUniversities = [];
        $processedUniversities = 0;

        foreach ($this->catalogue() as $slug => $entry) {
            $university = University::query()->where('slug', $slug)->first();

            if (! $university) {
                $skippedUniversities[] = $slug;
                continue;
            }

            $processedUniversities++;

            foreach ($entry['programs'] as $order => $program) {
                $name = trim($program['name']);
                $level = $program['degree_level'] ?? 'Bachelor';

                $existing = UniversityProgram::query()
                    ->where('university_id', $university->id)
                    ->whereRaw('LOWER(name) = ?', [Str::lower($name)])
                    ->whereRaw('LOWER(degree_level) = ?', [Str::lower($level)])
                    ->first();

                $values = [
                    'name' => $name,
                    'college' => $program['college'] ?? null,
                    'degree_level' => $level,
                    'study_modes' => $program['study_modes'] ?? null,
                    'duration_years' => $program['duration_years'] ?? null,
                    'description' => $program['description'] ?? null,
                    'admission_requirements' => null,
                    'is_active' => true,
                    'sort_order' => $program['sort_order'] ?? $order,
                ];

                if ($existing) {
                    // Do not erase administrator-entered information with null
                    // values from a source that does not publish those details.
                    foreach (['college', 'study_modes', 'duration_years', 'description'] as $field) {
                        if ($values[$field] === null) {
                            unset($values[$field]);
                        }
                    }

                    // Preserve CMS moderation and manual display ordering.
                    unset($values['is_active'], $values['sort_order']);

                    $existing->fill($values)->save();
                    $updated++;
                } else {
                    UniversityProgram::query()->create($values + [
                        'university_id' => $university->id,
                        'campus_id' => null,
                    ]);
                    $created++;
                }
            }
        }

        $this->command?->info('Institutions processed: '.$processedUniversities);
        $this->command?->info('University programs created: '.$created);
        $this->command?->info('Existing university programs updated: '.$updated);
        $this->command?->info('Existing programs were not deleted.');

        if ($skippedUniversities) {
            $this->command?->warn('Dataset institutions not found by slug: '.implode(', ', $skippedUniversities));
        }

        $this->command?->warn('Source coverage is institution-specific. This seeder is additive: it does not deactivate or delete older records that are absent from a source list. Review legacy records separately before presenting any institution catalogue as complete.');
    }

    /**
     * Verified catalogue records. Keep source URLs with the data so every
     * program list can be audited and refreshed independently.
     */
    private function catalogue(): array
    {
        return [
            'addis-ababa-university' => [
                'source' => 'https://admission.aau.edu.et/UndergraduateProgramsOnly',
                'verified_at' => '2026-12-24',
                'programs' => $this->aauPrograms(),
            ],
            'addis-ababa-science-technology-university' => [
                'source' => 'https://www.aastu.edu.et/registrar/',
                'verified_at' => '2026-12-24',
                'programs' => $this->aastuPrograms(),
            ],
            'haramaya-university' => [
                'sources' => [
                    'https://www.haramaya.edu.et/freshmandirectorate/academic-program/freshman-undergraduate-academic-programs/',
                    'https://www.haramaya.edu.et/postgraduate/postgraduate-program/postgraduate-academic-programs/',
                ],
                'verified_at' => '2026-12-24',
                'programs' => $this->haramayaPrograms(),
            ],
            'arba-minch-university' => [
                'sources' => [
                    'https://www.amu.edu.et/en/academic-programs',
                    'https://www.amu.edu.et/en/fece-academic-programs',
                    'https://www.amu.edu.et/en/cssh-home',
                    'https://amu.edu.et/en/biology',
                    'https://www.amu.edu.et/en/home-fmh',
                    'https://amu.edu.et/en/awti-water-supply-and-environmental-engineering',
                    'https://www.amu.edu.et/en/fece-academic-programs',
                    'https://www.amu.edu.et/en/awti-faculties/faculty-of-water-supply-and-environmental-engineering',
                ],
                'verified_at' => '2026-12-24',
                'programs' => $this->amuPrograms(),
            ],
            'bahir-dar-university' => [
                'source' => 'https://bdu.edu.et/registrar/node/154',
                'verified_at' => '2026-12-24',
                'programs' => $this->bahirDarPrograms(),
            ],
        ];
    }

    private function aauPrograms(): array
    {
        // Names transcribed from AAU's current admissions directory (68 entries).
        // The two freshman streams are retained because AAU includes them in its
        // published 68-program count; they are entry streams, not majors.
        return $this->rows([
            'Doctor of Medicine',
            'Doctor of Dental Medicine (DMD)',
            'Doctor of Veterinary Medicine (DVM)',
            'Public Administration and Development Management',
            'Mathematics',
            'Logistics and Supply Chain Management',
            'Marketing Management',
            'Pharmacy',
            'Construction Technology and Management',
            'Management',
            'Comprehensive Nursing',
            'Mathematics Education',
            'Educational Planning and Management',
            'Natural Science Freshman Program',
            'Information Systems',
            'Business Administration and Information Systems',
            'Social Science Freshman Program',
            'Law',
            'Chemistry Education',
            'Amharic Language, Literature and Folklore',
            'Medical Radiologic Technology',
            'Broadcast and Multimedia Journalism',
            'Ethiopian Sign Language and Interpretation',
            'Biomedical Engineering',
            'Geography Education',
            'Sociology and Social Anthropology',
            'Civics and Ethical Education',
            'Arabic Language and Communication',
            'English Education',
            'Chemical Engineering',
            'Geography and Environmental Studies',
            'Medical Laboratory Sciences',
            'History and Heritage Studies',
            'Computer Science',
            'Chemistry',
            'Physical Education',
            'Software Engineering and Computing Technology',
            'Psychology',
            'Physics Education',
            'Amharic Language and Literature Education',
            'Architecture',
            'Special Needs and Inclusive Education',
            'Afaan Oromoo and Literature Education',
            'Social Work',
            'History Education',
            'Fine Arts',
            'English Language and Literature',
            'Economics',
            'Urban Planning and Design',
            'Physics',
            'Midwifery',
            'Anesthesia',
            'Electrical and Computer Engineering',
            'Public Relations and Strategic Communication',
            'Statistics',
            'Theatre and Film Arts',
            'Music',
            'Political Science and International Relations',
            'Geology',
            'Veterinary Science',
            'Chinese Language',
            'Exercise and Sport Science',
            'Mechanical Engineering',
            'Biology',
            'Civil Engineering',
            'Biology Education',
            'Accounting and Finance',
            'Afan Oromo, Literature and Communication',
        ]);
    }


    private function aastuPrograms(): array
    {
        $programs = $this->rows([
            'Architecture',
            'Chemical Engineering',
            'Civil Engineering',
            'Electrical and Computer Engineering',
            'Electromechanical Engineering',
            'Environmental Engineering',
            'Mechanical Engineering',
            'Mining Engineering',
            'Software Engineering',
        ], 5);

        // Natural and applied sciences are listed separately by the Registrar;
        // their durations are not stated on that page, so leave them unknown.
        $programs = array_merge($programs, $this->rows([
            'Biotechnology',
            'Food Science and Applied Nutrition',
            'Geology',
            'Industrial Chemistry',
        ]));

        // The Registrar lists these as MBA specializations, not standalone
        // undergraduate degrees. Keep the specialization in the display name.
        $programs[] = [
            'name' => 'MBA - Industrial Management',
            'college' => 'College of Social Science & Humanities',
            'degree_level' => 'Master',
        ];
        $programs[] = [
            'name' => 'MBA - Construction Management',
            'college' => 'College of Social Science & Humanities',
            'degree_level' => 'Master',
        ];

        return $programs;
    }


    private function astuPrograms(): array
    {
        return $this->rows([
            'Applied Biology', 'Applied Chemistry', 'Applied Geology', 'Applied Mathematics',
            'Applied Physics', 'Architecture', 'Civil Engineering',
            'Construction Technology and Management', 'Urban Planning and Design',
            'Geomatics Engineering', 'Water Resources Engineering',
            'Computer Science and Engineering', 'Electronics and Communication Engineering',
            'Electrical Power and Control Engineering', 'Chemical Engineering',
            'Materials Science and Engineering', 'Mechanical Design and Manufacturing Engineering',
            'Mechanical Systems and Vehicle Engineering', 'Thermal and Aerospace Engineering',
        ]);
    }

    private function haramayaPrograms(): array
    {
        $undergraduate = [
            'Agribusiness and Value Chain Management', 'Agricultural Economics', 'Animal Sciences',
            'Environmental Sciences', 'Natural Resources Management', 'Plant Sciences',
            'Range Ecology and Biodiversity', 'Rural Development and Agricultural Extension',
            'Biology', 'Chemistry', 'Mathematics', 'Molecular Biology and Biotechnology', 'Physics',
            'Medicine', 'Clinical Pharmacy', 'Environmental Health', 'Medical Laboratory Science', 'Midwifery', 'Nursing',
            'Pediatrics and Child Health Nursing', 'Psychiatry', 'Public Health',
            'Computer Science', 'Information Science', 'Information Systems',
            'Information Technology', 'Software Engineering', 'Statistics',
            'Veterinary Medicine', 'Veterinary Laboratory Technology',
            'Agricultural Engineering', 'Civil Engineering', 'Chemical Engineering',
            'Electrical and Computer Engineering', 'Food Science and Postharvest Technology',
            'Food Technology and Process Engineering', 'Mechanical Engineering',
            'Hydraulic and Water Resources Engineering', 'Water Resource and Irrigation Engineering',
            'Water Supply and Environmental Engineering', 'Sport Science',
            'Gender and Development Studies', 'Geography and Environmental Studies', 'GIS',
            'History and Heritage Management', 'Afan Oromo, Literature and Communication',
            'Sociology', 'Tourism and Hotel Management', 'English Language and Literature',
            'Journalism and Mass Communication', 'Accounting and Finance', 'Economics',
            'Cooperatives', 'Management', 'Public Administration and Development Management',
            'Adult Education and Community Development', 'Educational Planning and Management',
            'Special Needs and Inclusive Education', 'Law',
        ];

        $programs = $this->rows($undergraduate, 4);

        // The official freshman directory publishes program-specific durations.
        foreach ([
            'Medicine' => 6.5,
            'Veterinary Medicine' => 6,
            'Clinical Pharmacy' => 5,
            'Agricultural Engineering' => 5,
            'Civil Engineering' => 5,
            'Chemical Engineering' => 5,
            'Electrical and Computer Engineering' => 5,
            'Food Science and Postharvest Technology' => 5,
            'Food Technology and Process Engineering' => 5,
            'Mechanical Engineering' => 5,
            'Hydraulic and Water Resources Engineering' => 5,
            'Water Resource and Irrigation Engineering' => 5,
            'Water Supply and Environmental Engineering' => 5,
            'Law' => 5,
        ] as $name => $duration) {
            foreach ($programs as &$program) {
                if ($program['name'] === $name) {
                    $program['duration_years'] = $duration;
                }
            }
            unset($program);
        }

        $groups = [
            'College of Agriculture and Environmental Sciences' => [
                'Master' => [
                    'Agricultural Economics', 'Agribusiness and Value Chain Management',
                    'Agriculture and Applied Economics', 'Environment and Natural Resource Economics',
                    'Agroforestry', 'Agro-meteorology and Natural Risk Management',
                    'Environmental Science and Management', 'Irrigation Agronomy', 'Soil Science',
                    'Agroecology', 'Agricultural Entomology', 'Agronomy', 'Horticulture',
                    'Integrated Pest Management', 'Plant Breeding', 'Plant Pathology',
                    'Seed Science', 'Seed Science and Technology', 'Weed Science',
                    'Animal Breeding and Genetics', 'Animal Nutrition', 'Animal Production',
                    'Dairy Science and Technology', 'Dairy Sciences',
                    'Range Ecology and Biodiversity Management',
                    'Rural Development and Agricultural Extension',
                    'Agricultural Communication and Innovation for Development',
                    'Agricultural Information and Communication Management',
                ],
                'PhD' => [
                    'Agricultural Economics', 'Agri-Business and Value Chain Management', 'Soil Science',
                    'Agricultural Entomology', 'Agronomy', 'Horticulture', 'Plant Breeding',
                    'Plant Pathology', 'Animal Breeding and Genetics', 'Animal Nutrition',
                    'Dairy Science Technology', 'Range Ecology and Dryland Biodiversity',
                    'Tropical Animal Production', 'Meat Science and Technology', 'Poultry Science',
                    'Rural Development and Agricultural Extension', 'Rural Development',
                ],
            ],
            'Haramaya Institute of Technology' => [
                'Master' => [
                    'Agricultural Machinery Engineering', 'Agricultural Mechanization Engineering',
                    'Chemical Engineering (Environmental Engineering)', 'Chemical Engineering (Process Engineering)',
                    'Communication System Engineering', 'Electrical Power Engineering',
                    'Food Science and Technology', 'Postharvest Technology', 'Food Engineering',
                    'Manufacturing Engineering', 'Engineering Hydrology', 'Hydraulic Engineering',
                    'Irrigation and Drainage Engineering', 'Soil and Water Conservation Engineering',
                    'Civil Engineering (Structural Engineering)',
                ],
                'PhD' => [
                    'Agricultural Machinery Engineering', 'Agricultural Mechanization Engineering',
                    'Irrigation and Drainage Engineering', 'Soil and Water Conservation Engineering',
                ],
            ],
            'College of Health and Medical Sciences' => [
                'Master' => [
                    'Clinical Epidemiology', 'Epidemiology', 'Field Epidemiology', 'General Public Health',
                    'Health Promotion and Behavior', 'Health Service Management', 'Public Health Nutrition',
                    'Reproductive Health', 'Adult Health Nursing', 'Maternity and Neonatal Nursing',
                    'Pediatric Development and Rehabilitating Nursing', 'Pediatrics and Child Health Nursing',
                    'Clinical Midwifery', 'Integrated Clinical and Community Mental Health',
                    'Clinical Chemistry', 'Hematology and Immunohematology',
                    'Laboratory Leadership and Quality Assurance', 'Medical Microbiology',
                    'Medical Parasitology', 'Tropical and Infectious Diseases', 'Climate Change and Health',
                    'Environmental Health', 'Occupational Health and Safety',
                    'Water Supply and Sanitation Management', 'Clinical Pharmacy', 'Pharmacology',
                ],
                'PhD' => [
                    'Medical Microbiology', 'Public Health', 'Environmental Health', 'Nursing',
                    'Tropical and Infectious Disease',
                ],
                'Doctoral Professional' => ['Doctor of Public Health'],
                'Specialty' => [
                    'Anesthesiology, Critical Care and Pain Medicine', 'Dermatology and Venereology',
                    'Emergency and Critical Care Medicine', 'General Surgery', 'Internal Medicine',
                    'Obstetrics and Gynecology', 'Orthopedics and Trauma Surgery',
                    'Pediatrics and Child Health',
                ],
                'Subspecialty' => [
                    'Gynecologic Oncology', 'Maternal Fetal Medicine', 'Urogynecology',
                ],
            ],
            'College of Natural and Computational Sciences' => [
                'Master' => [
                    'Biotechnology', 'Botany', 'Genetics', 'Microbiology', 'Chemistry',
                    'Physics', 'Mathematics', 'Mathematical Modeling',
                ],
                'PhD' => [
                    'Chemistry', 'Mathematics', 'Microbiology', 'Physics',
                ],
            ],
            'College of Social Sciences and Humanities' => [
                'Master' => [
                    'Teaching English as a Foreign Language', 'Afan Oromo Literature',
                    'Afan Oromo Teaching', 'Applied Linguistics at Afan Oromo',
                    'Climate Change and Disaster Risk Management', 'Geography and Environmental Studies',
                    'Environment and Land Resource Management', 'Urban and Regional Development Planning',
                    'GIS and Remote Sensing', 'Natural Resources Management',
                    'Agriculture and Climate Change', 'Urban Planning and Land Administration',
                    'History and Heritage Management', 'Peace and Development Studies',
                    'Sociology', 'Gender and Development Studies',
                ],
                'PhD' => [
                    'Teaching English as a Foreign Language', 'Language Education Policy Studies',
                    'Peace and Development Studies', 'Climate Change and Disaster Risk Management',
                    'Geography and Environmental Studies', 'Afaan Oromoo and Literature',
                ],
            ],
            'Sport Sciences Academy' => [
                'Master' => [
                    'Sport Medicine', 'Sport Nutrition', 'Coaching and Therapy Science',
                    'Exercise Physiology', 'Teaching Physical Education',
                ],
                'PhD' => ['Sport Sciences'],
            ],
            'College of Education and Behavioral Sciences' => [
                'Master' => [
                    'Adult Education and Community Development', 'Adult Education and Lifelong Learning',
                    'Curriculum and Instruction', 'Curriculum Evaluation and Research',
                    'Education and Quality Assurance', 'Educational Information and Communication Management',
                    'Educational Leadership', 'School Leadership', 'Educational Leadership and Management',
                    'Leadership in TVET', 'Social Psychology', 'Educational Psychology',
                    'Special Needs and Inclusive Education', 'Development Disability',
                ],
                'PhD' => [
                    'Adult and Non-Formal Education', 'Education Curriculum Studies',
                    'Educational Leadership and Policy Studies', 'Educational Psychology',
                    'Inclusive Education',
                ],
            ],
            'College of Computing and Informatics' => [
                'Master' => [
                    'Artificial Intelligence', 'Computer Science', 'Data Sciences',
                    'Information Science', 'Biostatistics', 'Statistics',
                ],
                'PhD' => ['Biostatistics'],
            ],
            'College of Veterinary Medicine' => [
                'Master' => [
                    'Veterinary Epidemiology', 'Veterinary Microbiology', 'Veterinary Public Health',
                    'Farm Animal Medicine', 'Obstetrics and Gynecology', 'Veterinary Parasitology',
                ],
                'PhD' => ['Food Safety and Zoonosis'],
            ],
            'College of Law' => [
                'Master' => ['International Business and Economic Law'],
                'PhD' => ['Law'],
            ],
            'College of Business and Economics' => [
                'Master' => [
                    'Business Administration', 'Accounting and Finance', 'Development Economics',
                    'Energy Economics', 'Public Policy Management',
                ],
                'PhD' => ['Business and Economics'],
            ],
        ];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = [
                        'name' => $name,
                        'college' => $college,
                        'degree_level' => $level,
                    ];
                }
            }
        }

        return $programs;
    }


    private function amuPrograms(): array
    {
        // AMU publishes its catalogue across faculty/college pages. The entries
        // below are transcribed from those official pages; old undated lists are
        // retained only where they identify a named program, not as proof of a
        // current intake or delivery mode.
        return [
            ['name' => 'Meteorology and Hydrology', 'degree_level' => 'Bachelor', 'college' => 'Faculty of Meteorology and Hydrology'],
            ['name' => 'Meteorology', 'degree_level' => 'Master', 'college' => 'Faculty of Meteorology and Hydrology'],
            ['name' => 'Climate Change and Sustainable Development', 'degree_level' => 'Master', 'college' => 'Faculty of Meteorology and Hydrology'],
            ['name' => 'Geoinformation and Earth Observation for Hydrology', 'degree_level' => 'Master', 'college' => 'Faculty of Meteorology and Hydrology'],
            ['name' => 'Meteorology', 'degree_level' => 'PhD', 'college' => 'Faculty of Meteorology and Hydrology'],
            ['name' => 'Climate Change and Sustainable Development', 'degree_level' => 'PhD', 'college' => 'Faculty of Meteorology and Hydrology'],
            ['name' => 'Geoinformation and Earth Observation for Hydrology', 'degree_level' => 'PhD', 'college' => 'Faculty of Meteorology and Hydrology'],
            ['name' => 'Electrical Engineering', 'degree_level' => 'Bachelor', 'college' => 'Faculty of Electrical and Computer Engineering'],
            ['name' => 'Power System Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Electrical and Computer Engineering'],
            ['name' => 'Computer Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Electrical and Computer Engineering'],
            ['name' => 'Control and Instrumentation Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Electrical and Computer Engineering'],
            ['name' => 'Water Supply and Environmental Engineering', 'degree_level' => 'Bachelor', 'college' => 'Faculty of Water Supply and Environmental Engineering'],
            ['name' => 'Water Supply and Sanitation Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Water Supply and Environmental Engineering'],
            ['name' => 'Water and Environmental Engineering', 'degree_level' => 'PhD', 'college' => 'Faculty of Water Supply and Environmental Engineering'],
            ['name' => 'Water Supply and Sanitary Engineering', 'degree_level' => 'PhD', 'college' => 'Faculty of Water Supply and Environmental Engineering'],
            ['name' => 'Applied Biology', 'degree_level' => 'Bachelor', 'college' => 'Department of Biology'],
            ['name' => 'Biology Laboratory Technology', 'degree_level' => 'Bachelor', 'college' => 'Department of Biology'],
            ['name' => 'Biotechnology', 'degree_level' => 'Bachelor', 'college' => 'Department of Biology'],
            ['name' => 'Aquatic Science and Aquaculture', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Biodiversity Conservation and Management', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Biomedical Sciences', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Biotechnology', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Botanical Science', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Environmental Sciences', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Medical Entomology and Vector Control', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Wildlife Management', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Zoological Science', 'degree_level' => 'Master', 'college' => 'Department of Biology'],
            ['name' => 'Biotechnology', 'degree_level' => 'PhD', 'college' => 'Department of Biology'],
            ['name' => 'Biodiversity Conservation and Management', 'degree_level' => 'PhD', 'college' => 'Department of Biology'],
            ['name' => 'Infectious Disease', 'degree_level' => 'PhD', 'college' => 'Department of Biology'],
            ['name' => 'Environmental Science', 'degree_level' => 'PhD', 'college' => 'Department of Biology'],
            ['name' => 'Statistics', 'degree_level' => 'Bachelor', 'college' => 'Department of Statistics'],
            ['name' => 'Civil Engineering', 'degree_level' => 'Bachelor', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Surveying', 'degree_level' => 'Bachelor', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Geotechnical Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Structural Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Construction Technology and Management', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Road and Transport Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Geography and Environmental Studies', 'degree_level' => 'Bachelor'],
            ['name' => 'History and Heritage Management', 'degree_level' => 'Bachelor'],
            ['name' => 'Amharic Language and Literature', 'degree_level' => 'Bachelor'],
            ['name' => 'Civic and Ethical Studies', 'degree_level' => 'Bachelor'],
            ['name' => 'Sociology and Anthropology', 'degree_level' => 'Bachelor'],
            ['name' => 'English Language and Literature', 'degree_level' => 'Bachelor'],
            ['name' => 'Psychology', 'degree_level' => 'Bachelor'],
            ['name' => 'Adult Education and Community Development', 'degree_level' => 'Bachelor'],
            ['name' => 'Special Needs and Inclusive Education', 'degree_level' => 'Bachelor'],
            ['name' => 'Educational Planning and Management', 'degree_level' => 'Bachelor'],
            ['name' => 'Plant Science', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Animal Science', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Veterinary Science', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Fisheries and Other Aquatic Sciences', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Rural Development and Agricultural Extension', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Agribusiness and Value Chain Management', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Agricultural Economics', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Forestry', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Natural Resources Management', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Horticulture', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Food Science and Postharvest Technology', 'degree_level' => 'Bachelor', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Agronomy', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Soil Science', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Plant Breeding', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Animal Nutrition', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Animal Production', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Animal Genetics and Breeding', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Dairy Science and Technology', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Veterinary Public Health', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Veterinary Epidemiology', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Veterinary Parasitology', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Watershed Management', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Agroforestry', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Irrigation Agronomy', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Postharvest Management', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Sustainable Natural Resource Development', 'degree_level' => 'Master', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Animal Nutrition and Feed Processing', 'degree_level' => 'PhD', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Soil and Water Management', 'degree_level' => 'PhD', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Horticulture', 'degree_level' => 'PhD', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Animal Production', 'degree_level' => 'PhD', 'college' => 'College of Agricultural Sciences'],
            ['name' => 'Economics', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Management', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Accounting and Finance', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Tourism Management', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Hotel Management', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Finance and Development Economics', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Logistics and Supply Chain Management', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Business Administration and Information Systems', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Marketing Management', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Cooperative Accounting and Auditing', 'degree_level' => 'Bachelor', 'college' => 'College of Business and Economics'],
            ['name' => 'Economic Policy Analysis', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Development Economics', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Industrial Economics', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Financial Economics', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Natural Resources and Environmental Economics', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Business Administration', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Finance and Investment', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Human Resource Management', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Entrepreneurship', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Project Management', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Tourism and Hospitality Management', 'degree_level' => 'Master', 'college' => 'College of Business and Economics'],
            ['name' => 'Development Economics', 'degree_level' => 'PhD', 'college' => 'College of Business and Economics'],
            ['name' => 'Management Studies', 'degree_level' => 'PhD', 'college' => 'College of Business and Economics'],
            ['name' => 'Accounting and Finance', 'degree_level' => 'PhD', 'college' => 'College of Business and Economics'],
            ['name' => 'Psychology', 'degree_level' => 'Bachelor', 'college' => 'School of Pedagogical and Behavioral Sciences'],
            ['name' => 'Adult Education and Community Development', 'degree_level' => 'Bachelor', 'college' => 'School of Pedagogical and Behavioral Sciences'],
            ['name' => 'Educational Psychology', 'degree_level' => 'Master', 'college' => 'School of Pedagogical and Behavioral Sciences'],
            ['name' => 'Curriculum and Inclusive Studies', 'degree_level' => 'Master', 'college' => 'School of Pedagogical and Behavioral Sciences'],
            ['name' => 'Educational Planning and Management', 'degree_level' => 'Master', 'college' => 'School of Pedagogical and Behavioral Sciences'],
        ];
    }


    private function bahirDarPrograms(): array
    {
        $groups = [
            'Bahir Dar Institute of Technology' => [
                'Master' => [
                    'Hydraulic Engineering', 'Engineering Hydrology', 'Water Supply and Sanitary Engineering',
                    'Irrigation Engineering and Management', 'Construction Technology and Management',
                    'Structural Engineering', 'Geotechnical Engineering', 'Road and Transport Engineering',
                    'Materials Science and Engineering', 'Sustainable Energy Engineering', 'Automotive Engineering',
                    'Electromechanical Engineering', 'Production Engineering and Management',
                    'Agricultural Mechanization Engineering', 'Mechanical Design', 'Thermal Engineering',
                    'Manufacturing Engineering', 'Power System Engineering', 'Energy Informatics',
                    'Control System Engineering', 'Computer System Engineering (AI and Data Science)',
                    'Computer System Engineering (Networking and Cyber Security)', 'Communication System Engineering',
                    'Biomedical Engineering', 'Space Science Engineering', 'Optics and Optical Communication',
                    'Electric Mobility Engineering', 'Microelectronics Engineering', 'Process Engineering',
                    'Environmental Engineering', 'Food Technology', 'Food Safety and Quality', 'Sugar Technology',
                    'Applied Human Nutrition', 'Polymer Science and Engineering', 'Nuclear Engineering',
                    'Postharvest Management and Engineering', 'Software Engineering', 'Computer Science',
                    'Information Technology', 'Artificial Intelligence and Data Science',
                    'Industrial Biotechnology', 'Industrial Management',
                ],
                'PhD' => [
                    'Hydraulic Engineering', 'Hydrology and Water Resources Management',
                    'Water Supply and Sanitary Engineering', 'Irrigation Engineering and Management',
                    'Construction Engineering and Management', 'Structural Engineering', 'Geotechnical Engineering',
                    'Road and Transport Engineering', 'Sustainable Energy Engineering',
                    'Agricultural Mechanization Engineering', 'Agricultural Machinery Engineering',
                    'Mechanical Design', 'Thermal Engineering', 'Manufacturing Engineering',
                    'Power System Engineering', 'Control System Engineering',
                    'Computer System Engineering (Networking and Cyber Security)',
                    'Communication System Engineering', 'Postharvest Engineering and Management',
                    'Food Engineering', 'Biochemical Engineering', 'Process Engineering and Design',
                    'Environmental and Biological Engineering', 'Industrial and Environmental Biotechnology',
                    'Nano Science and Engineering', 'Polymer Science and Engineering',
                    'Computer (Communication and Network Systems)',
                    'Computer Science (Artificial Intelligence and Robotics)',
                    'Computer Science (Cyber Security)', 'Computer Science (Data Science)',
                    'Civil Engineering (Structural Engineering)',
                    'Computer Engineering (Intelligent and Adaptive Systems)',
                ],
            ],
            'Ethiopian Institute of Textile and Fashion Technology' => [
                'Master' => [
                    'Textile Chemistry', 'Textile Manufacturing', 'Fashion Technology',
                    'Leather Products Design and Engineering', 'Fashion Design',
                    'Fiber Science and Technology', 'Textile Technology',
                    'Textile Material Science and Engineering', 'Fashion Marketing',
                ],
                'PhD' => [
                    'Textile Technology', 'Fiber and Polymer Science', 'Smart and Functional Textiles',
                    'Textile Chemical Processing', 'Textile Design and Manufacturing',
                    'Textile Material Science and Engineering', 'Leather Technology',
                    'Footwear Design and Engineering',
                ],
            ],
            'College of Medicine and Health Sciences' => [
                'Master' => [
                    'Medical Microbiology', 'Parasitology and Vector Control', 'Pharmacology',
                    'Pediatric Nursing', 'Clinical Midwifery', 'Adult Health Nursing', 'Surgical Nursing',
                    'Hematology and Immunohematolology', 'Epidemiology', 'Public Health Genomics',
                    'Reproductive Health', 'General Public Health', 'Public Health Nutrition',
                    'Health Promotion', 'Health System and Project Management', 'Health Informatics',
                    'Water, Sanitation and Hygiene', 'Environmental Health', 'Biostatistics',
                    'Integrated Clinical and Community Mental Health',
                    'Emergency Medicine and Critical Care Nursing',
                ],
                'PhD' => [
                    'Public Health', 'Public Health Nutrition', 'Environmental Health', 'Reproductive Health',
                    'Epidemiology', 'Biostatistics', 'Nursing',
                ],
                'Doctoral Professional' => ['Doctor of Nursing Practice'],
                'Specialty' => [
                    'General Surgery', 'Gynecology and Obstetrics', 'Internal Medicine',
                    'Orthopedics and Trauma Management', 'Pediatrics and Child Health',
                    'Dermatovenerology', 'Anesthesiology and Critical Care', 'Ophthalmology',
                    'Psychiatry', 'Radiology and Imaging',
                    'Otolaryngology-Head and Neck Surgery', 'Emergency and Critical Medicine',
                ],
                'Subspecialty' => [
                    'Gynecology Oncology', 'Urologic Surgery',
                    'Pulmonology and Critical Care Medicine',
                    'Urogynecology and Pelvic Floor Reconstructive Surgery',
                    'Advanced Head and Neck Surgery', 'Maternal and Fetal Medicine',
                    'Pediatrics Otolaryngology and Facial Plastic Surgery',
                ],
            ],
            'College of Agriculture and Environmental Sciences' => [
                'Master' => [
                    'Agronomy', 'Agricultural Economics', 'Fisheries and Aquaculture',
                    'Aquatic and Wetland Ecosystems Management', 'Animal Genetics and Breeding',
                    'Feeds and Animal Nutrition', 'Apiculture', 'Animal Production', 'Plant Breeding',
                    'Plant Protection', 'Horticulture', 'Land Resources Management',
                    'Rural Development Management', 'Agricultural Extension and Innovation',
                    'Seed Science and Technology', 'Wildlife Conservation and Ecotourism Management',
                    'Soil Science', 'Soil Conservation and Watershed Management',
                    'Environment and Natural Resource Economics', 'Agroforestry',
                    'Agricultural Entomology', 'Plant Pathology',
                    'Plant Quarantine and Agricultural Pesticides',
                ],
                'PhD' => [
                    'Agronomy', 'Animal Production', 'Apiculture', 'Fisheries and Aquaculture',
                    'Soil Science', 'Animal Genetics and Breeding', 'Animal Nutrition',
                    'Aquatic and Wetland Ecosystems Management', 'Horticulture', 'Rural Development',
                    'Plant Pathology', 'Plant Breeding and Genetics', 'Agricultural Economics',
                ],
            ],
            'College of Science' => [
                'Master' => [
                    'Mathematics', 'Biology (Botanical Science)', 'Biology (Applied Microbiology)',
                    'Biology (Biomedical Science)', 'Biology (Applied Genetics)',
                    'Biology (Zoological Science)', 'Ecological and Systematic Zoology',
                    'Chemistry', 'Physics', 'Statistics', 'Industrial Quality Control and Management',
                ],
                'PhD' => [
                    'Mathematics', 'Physics', 'Plant Biology', 'Applied Microbiology',
                    'Biomedical Sciences', 'Statistics', 'Chemistry', 'Wildlife Ecology and Conservation',
                    'Entomology',
                ],
            ],
            'College of Education' => [
                'Master' => [
                    'Curriculum and Instruction', 'Adult Education and Community Development',
                    'International and Comparative Education', 'Educational Planning and Management',
                    'Educational Psychology', 'Educational Leadership', 'School Leadership',
                    'Social Psychology', 'Educational Measurement and Evaluation',
                    'Counseling Psychology', 'Early Childhood Care and Education',
                    'Special Needs and Inclusive Education', 'Applied Developmental Psychology',
                    'Educational Sciences: Teaching of Mathematics',
                    'Educational Sciences: Teaching of Science Subjects',
                    'Teaching English as a Foreign Language', 'Teaching Amharic', 'Clinical Psychology',
                ],
                'PhD' => [
                    'Curriculum and Instruction', 'Educational Policy and Leadership',
                    'Educational Psychology', 'Teaching Amharic',
                    'Teaching English as a Foreign Language (TEFL)', 'Mathematics Education',
                    'Science Education',
                ],
            ],
            'College of Business and Economics' => [
                'Master' => [
                    'Accounting and Auditing', 'Business Administration',
                    'Public Management and Governance', 'Economics',
                    'Development Economics', 'Logistics and Supply Chain Management',
                    'Marketing Management', 'Banking and Financial Markets',
                    'Tourism Business Administration',
                ],
                'PhD' => [
                    'Economics', 'Accounting and Finance', 'Management Studies',
                    'Marketing Management', 'Logistics and Supply Chain Management',
                ],
            ],
            'Faculty of Social Science' => [
                'Master' => [
                    'Geography and Environmental Studies', 'Population Studies',
                    'Geo-information Science', 'Social Anthropology', 'Environmental Management',
                    'Social Work', 'History', 'Heritage and Museum Studies', 'Political Science',
                    'Peace and Conflict Studies', 'Gender and Development Studies', 'Sociology',
                    'Urban and Regional Development Planning',
                ],
                'PhD' => [
                    'Geography and Environmental Studies', 'History',
                    'Political Science and International Studies', 'Social Anthropology',
                    'Geospatial Analytics and Remote Sensing', 'Social Work and Social Development',
                ],
            ],
            'Faculty of Humanities' => [
                'Master' => [
                    'Literature', 'Amharic Literature', 'Folklore and Cultural Studies',
                    'Media and Communication', 'Applied Linguistics and Communication',
                    'Ge’ez Language and Literature',
                ],
                'PhD' => [
                    'Literature', 'Amharic Literature', 'Media and Communication',
                    'Folklore', 'Ge’ez',
                ],
            ],
            'Institute of Disasters Risk Management and Food Security' => [
                'Master' => [
                    'Disaster Risk Management and Sustainable Development',
                    'Livelihood and Food Security',
                    'Disaster Risk Management and Food Systems Resilience',
                ],
                'PhD' => ['Disaster Risk Science'],
            ],
            'Institute of Land Administration' => [
                'Master' => [
                    'Land Administration and Management', 'Real Property Valuation',
                    'Real Property Law', 'Geomatics',
                    'Land Use Planning and Development Management',
                ],
                'PhD' => ['Land Policy and Governance', 'Urban Planning and Development'],
            ],
            'School of Law' => [
                'Master' => [
                    'Criminal Justice and Human Rights', 'Environment and Land Law',
                    'Business and Corporate Law', 'Construction Law and Dispute Resolution',
                    'Governance and Development',
                ],
                'PhD' => ['Law'],
            ],
            'School of Earth Sciences' => [
                'Master' => ['Petrology', 'Hydrogeology', 'Economic Geology', 'Geophysics'],
                'PhD' => ['Earth Sciences (Hydrogeology)'],
            ],
            'Sport Academy' => [
                'Master' => [
                    'Sport Science (Athletics Coaching)', 'Sport Science (Basketball Coaching)',
                    'Sport Science (Football Coaching)', 'Sport Science (Handball Coaching)',
                    'Sport Science (Volleyball Coaching)', 'Sport Management',
                    'Teaching Physical Education', 'Exercise Physiology',
                ],
                'PhD' => [
                    'Sport Science (Coaching Athletics)', 'Sport Science (Coaching Volleyball)',
                    'Sport Science (Coaching Football)',
                ],
            ],
            'Institute of Biotechnology' => [
                'Master' => [
                    'Agricultural Biotechnology', 'Medical Biotechnology',
                    'Environmental Biotechnology', 'Bioinformatics and Database Management',
                ],
                'PhD' => ['Biotechnology'],
            ],
            'School of Veterinary Medicine' => [
                'Master' => [
                    'Veterinary Epidemiology and Economics', 'Veterinary Microbiology',
                    'Veterinary Public Health',
                ],
            ],
        ];

        $programs = [];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = [
                        'name' => $name,
                        'college' => $college,
                        'degree_level' => $level,
                    ];
                }
            }
        }

        return $programs;
    }

    private function rows(array $names, ?float $duration = null): array
    {
        return array_map(fn (string $name) => [
            'name' => $name,
            'degree_level' => 'Bachelor',
            'duration_years' => $duration,
        ], $names);
    }
}
