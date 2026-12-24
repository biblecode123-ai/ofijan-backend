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

        $this->command?->warn('This is the first verified catalogue batch, not yet a complete catalogue for every institution in the database.');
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
                'source' => 'https://www.haramaya.edu.et/freshmandirectorate/academic-program/freshman-undergraduate-academic-programs/',
                'verified_at' => '2026-12-24',
                'programs' => $this->haramayaPrograms(),
            ],
            'arba-minch-university' => [
                'sources' => [
                    'https://www.amu.edu.et/en/academic-programs',
                    'https://www.amu.edu.et/en/fece-academic-programs',
                    'https://www.amu.edu.et/en/cssh-home',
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
        $names = [
            'Doctor of Medicine', 'Doctor of Dental Medicine (DMD)', 'Doctor of Veterinary Medicine (DVM)',
            'Public Administration and Development Management', 'Mathematics',
            'Logistics and Supply Chain Management', 'Marketing Management', 'Pharmacy',
            'Construction Technology and Management', 'Management', 'Comprehensive Nursing',
            'Educational Planning and Management', 'Information Systems',
            'Business Administration and Information Systems', 'Law',
            'Medical Radiologic Technology', 'Broadcast and Multimedia Journalism',
            'Ethiopian Sign Language and Interpretation', 'Biomedical Engineering',
            'Sociology and Social Anthropology', 'Civics and Ethical Education',
            'Arabic Language and Communication', 'English Education',
            'Chemical Engineering', 'Geography and Environmental Studies',
            'Medical Laboratory Sciences', 'History and Heritage Studies',
            'Computer Science', 'Chemistry', 'Physical Education',
            'Software Engineering and Computing Technology', 'Psychology', 'Physics Education',
            'Amharic Language and Literature Education', 'Architecture',
            'Special Needs and Inclusive Education', 'Afaan Oromoo and Literature Education',
            'Social Work', 'History Education', 'Fine Arts', 'English Language and Literature',
            'Economics', 'Urban Planning and Design', 'Physics', 'Midwifery', 'Anesthesia',
            'Electrical and Computer Engineering', 'Public Relations and Strategic Communication',
            'Statistics', 'Theatre and Film Arts', 'Music',
            'Political Science and International Relations', 'Geology', 'Veterinary Science',
            'Chinese Language', 'Exercise and Sport Science', 'Mechanical Engineering',
            'Biology', 'Civil Engineering', 'Biology Education', 'Accounting and Finance',
            'Afan Oromo, Literature and Communication',
        ];

        return $this->rows($names);
    }

    private function aastuPrograms(): array
    {
        return $this->rows([
            'Architecture', 'Chemical Engineering', 'Civil Engineering',
            'Electrical and Computer Engineering', 'Electromechanical Engineering',
            'Environmental Engineering', 'Mechanical Engineering', 'Mining Engineering',
            'Software Engineering', 'Biotechnology', 'Food Science and Applied Nutrition',
            'Geology', 'Industrial Chemistry',
        ]);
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
        $fourYear = [
            'Agribusiness and Value Chain Management', 'Agricultural Economics', 'Animal Sciences',
            'Environmental Sciences', 'Natural Resources Management', 'Plant Sciences',
            'Range Ecology and Biodiversity', 'Rural Development and Agricultural Extension',
            'Biology', 'Chemistry', 'Mathematics', 'Molecular Biology and Biotechnology', 'Physics',
            'Environmental Health', 'Medical Laboratory Science', 'Midwifery', 'Nursing',
            'Pediatrics and Child Health Nursing', 'Psychiatry', 'Public Health',
            'Computer Science', 'Information Science', 'Information Systems',
            'Information Technology', 'Software Engineering', 'Statistics',
            'Veterinary Laboratory Technology', 'Sport Science',
            'Gender and Development Studies', 'Geography and Environmental Studies', 'GIS',
            'History and Heritage Management', 'Afan Oromo, Literature and Communication',
            'Sociology', 'Tourism and Hotel Management', 'English Language and Literature',
            'Journalism and Mass Communication', 'Accounting and Finance', 'Economics',
            'Cooperatives', 'Management', 'Public Administration and Development Management',
            'Adult Education and Community Development', 'Educational Planning and Management',
            'Special Needs and Inclusive Education',
        ];

        $rows = $this->rows($fourYear, 4);

        foreach ([
            'Medicine' => 6.5,
            'Veterinary Medicine' => 6,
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
            $rows[] = ['name' => $name, 'degree_level' => 'Bachelor', 'duration_years' => $duration];
        }

        return $rows;
    }

    private function amuPrograms(): array
    {
        return [
            ['name' => 'Meteorology and Hydrology', 'degree_level' => 'Bachelor'],
            ['name' => 'Meteorology', 'degree_level' => 'Master'],
            ['name' => 'Climate Change and Sustainable Development', 'degree_level' => 'Master'],
            ['name' => 'Geoinformation and Earth Observation for Hydrology', 'degree_level' => 'Master'],
            ['name' => 'Meteorology', 'degree_level' => 'PhD'],
            ['name' => 'Climate Change and Sustainable Development', 'degree_level' => 'PhD'],
            ['name' => 'Geoinformation and Earth Observation for Hydrology', 'degree_level' => 'PhD'],
            ['name' => 'Electrical Engineering', 'degree_level' => 'Bachelor'],
            ['name' => 'Water Supply and Environmental Engineering', 'degree_level' => 'Bachelor'],
            ['name' => 'Water Supply and Sanitary Engineering', 'degree_level' => 'Master'],
            ['name' => 'Water and Environmental Engineering', 'degree_level' => 'PhD'],
            ['name' => 'Water Supply and Sanitary Engineering', 'degree_level' => 'PhD'],
            ['name' => 'Geography and Environmental Studies', 'degree_level' => 'Bachelor'],
            ['name' => 'History and Heritage Management', 'degree_level' => 'Bachelor'],
            ['name' => 'Ethiopian Languages and Literature - Amharic', 'degree_level' => 'Bachelor'],
            ['name' => 'Ethiopian Languages and Literature - Gammotho', 'degree_level' => 'Bachelor'],
            ['name' => 'Civic and Ethical Studies', 'degree_level' => 'Bachelor'],
            ['name' => 'Social Anthropology', 'degree_level' => 'Bachelor'],
            ['name' => 'Sociology', 'degree_level' => 'Bachelor'],
            ['name' => 'English Language and Literature', 'degree_level' => 'Bachelor'],
            ['name' => 'Environment and Natural Resources Management', 'degree_level' => 'PhD'],
            ['name' => 'Disaster Risk Management', 'degree_level' => 'PhD'],
            ['name' => 'Teaching English Language', 'degree_level' => 'PhD'],
            ['name' => 'Social Anthropology', 'degree_level' => 'PhD'],
            ['name' => 'Social Anthropology', 'degree_level' => 'Master'],
            ['name' => 'Environmental Change Management', 'degree_level' => 'Master'],
            ['name' => 'Geoinformatics', 'degree_level' => 'Master'],
            ['name' => 'Governance and Development Studies', 'degree_level' => 'Master'],
            ['name' => 'Applied Linguistics in Teaching Amharic', 'degree_level' => 'Master'],
            ['name' => 'History and Heritage Management', 'degree_level' => 'Master'],
            ['name' => 'English Linguistics', 'degree_level' => 'Master'],
            ['name' => 'English Literature', 'degree_level' => 'Master'],
            ['name' => 'Teaching English as a Foreign Language', 'degree_level' => 'Master'],
        ];
    }


    /**
     * Postgraduate programs published by the Bahir Dar University Main Registrar.
     * This is a verified postgraduate batch, not the university's full catalogue.
     */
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
                    'Hematology and Immunohematology', 'Epidemiology', 'Public Health Genomics',
                    'Reproductive Health', 'General Public Health', 'Public Health Nutrition',
                    'Health Promotion', 'Health System and Project Management', 'Health Informatics',
                    'Water, Sanitation and Hygiene', 'Environmental Health', 'Biostatistics',
                    'Integrated Clinical and Community Mental Health',
                    'Emergency Medicine and Critical Care Nursing',
                ],
                'PhD' => [
                    'Public Health', 'Public Health Nutrition', 'Environmental Health', 'Reproductive Health',
                    'Epidemiology', 'Biostatistics', 'Nursing', 'Doctor of Nursing Practice',
                ],
                'Specialty' => [
                    'General Surgery', 'Gynecology and Obstetrics', 'Internal Medicine',
                    'Orthopedics and Trauma Management', 'Pediatrics and Child Health',
                    'Dermatovenerology', 'Anesthesiology and Critical Care', 'Ophthalmology',
                    'Psychiatry', 'Radiology and Imaging',
                    'Otolaryngology-Head and Neck Surgery', 'Emergency and Critical Medicine',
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
