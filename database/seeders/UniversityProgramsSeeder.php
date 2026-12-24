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
                    foreach (['college', 'study_modes', 'duration_years', 'description', 'admission_requirements'] as $field) {
                        if (
                            $values[$field] === null
                            || ($field === 'college' && filled($existing->college))
                            || ($field === 'study_modes' && filled($existing->study_modes))
                        ) {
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
                'sources' => [
                    'https://admission.aau.edu.et/UndergraduateProgramsOnly',
                    'https://portal.aau.edu.et/Web/ProgramList',
                    'https://www.aau.edu.et/college/CSSAH/programs',
                    'https://etd.aau.edu.et/communities/f3ac2098-dbda-4fb6-b6a7-dc32aff4384d',
                    'https://etd.aau.edu.et/communities/d5c1aee8-3376-4872-911e-bf3d2360d647',
                    'https://portal.aau.edu.et/Web/Announcement/List?instructionId=a5dafd43-0cf3-4d9c-8bbb-c946562368ea&studyLevel=Undergraduate',
                    'https://www.aau.edu.et/wp-content/uploads/2023/09/Placement-of-First-Year-Students_2015_EntryV3.pdf',
                ],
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
                    'https://amu.edu.et/en/cssh-home',
                    'https://www.amu.edu.et/en/home-dges',
                    'https://amu.edu.et/en/about-amu',
                    'https://www.amu.edu.et/en/academics/main-menu-schools/main-menu-schools-school-of-pedagogical-and-behavioural-sciences',
                ],
                'verified_at' => '2026-12-24',
                'programs' => $this->amuPrograms(),
            ],
            'bahir-dar-university' => [
                'sources' => [
                    'https://bdu.edu.et/registrar/node/154',
                    'https://bdu.edu.et/registrar/sites/default/files/2025-08/All%20Programs.pdf',
                    'https://www.bdu.edu.et/cde/ug-extension',
                    'https://www.bdu.edu.et/cde/ug-distance',
                    'https://bdu.edu.et/cde/index.php/de/node/140',
                    'https://bdu.edu.et/cobe/fr/node/192?language=fr',
                ],
                'verified_at' => '2026-12-24',
                'programs' => $this->bahirDarPrograms(),
            ],
            'jimma-university' => [
                'source' => 'https://ju.edu.et/?q=list-all-programmes-jimma-university',
                'verified_at' => '2026-12-24',
                'programs' => $this->jimmaPrograms(),
            ],
            'dire-dawa-university' => [
                'source' => 'https://www.ddu.edu.et/public/uploads/attachment/attachment_20251112175336.pdf',
                'verified_at' => '2026-12-24',
                'programs' => $this->direDawaPrograms(),
            ],
            'dilla-university' => [
                'source' => 'https://portal.du.edu.et/Web/ProgramList',
                'verified_at' => '2026-12-24',
                'programs' => $this->dillaPrograms(),
            ],
            'debre-berhan-university' => [
                'sources' => [
                    'https://www.dbu.edu.et/colleges/cssh/',
                    'https://www.dbu.edu.et/colleges/canr/canr_dean_message',
                    'https://www.dbu.edu.et/colleges/cncs/index',
                    'https://www.dbu.edu.et/colleges/coc/',
                    'https://www.dbu.edu.et/colleges/cobe/cobe_department_programs?deptid=32',
                    'https://www.dbu.edu.et/img/blog/for-website0001-184324.pdf',
                ],
                'verified_at' => '2026-12-24',
                'programs' => $this->debreBerhanPrograms(),
            ],
            'oda-bultum-university' => [
                'sources' => [
                    'https://obu.edu.et/?page_id=3009',
                    'https://obu.edu.et/?page_id=3015',
                    'https://obu.edu.et/?page_id=2549',
                    'https://obu.edu.et/?page_id=2642',
                    'https://obu.edu.et/?page_id=2647',
                    'https://obu.edu.et/?page_id=2636',
                    'https://obu.edu.et/?page_id=2945',
                    'https://obu.edu.et/?page_id=2627',
                ],
                'verified_at' => '2026-12-24',
                'programs' => $this->odaBultumPrograms(),
            ],
            'salale-university' => [
                'sources' => [
                    'https://www.slu.edu.et/SLU_WEB/colleges/natural-sciences/bsc-programs.php',
                    'https://www.slu.edu.et/SLU_WEB/colleges/natural-sciences/chemistry.php',
                    'https://slu.edu.et/SLU_WEB/schools/school-of-law/',
                    'https://slu.edu.et/SLU_WEB/colleges/agricultural-and-natural-resource/background.php',
                    'https://slu.edu.et/SLU_WEB/colleges/social-science-and-humanities/history-and-heritage-management.php',
                    'https://www.slu.edu.et/SLU_WEB/Administration/academic-programs-directorate.php',
                ],
                'verified_at' => '2026-12-24',
                'programs' => $this->salalePrograms(),
            ],
        ];
    }

    private function aauPrograms(): array
    {
        // Names follow AAU's current 68-entry admissions directory. College
        // values use current AAU academic-unit names and are cross-checked
        // against Registrar program/placement pages and current college pages.
        // Freshman streams are not degree programs and remain unassigned.
        $programs = $this->rows([
            'Doctor of Medicine', 'Doctor of Dental Medicine (DMD)',
            'Doctor of Veterinary Medicine (DVM)', 'Public Administration and Development Management',
            'Mathematics', 'Logistics and Supply Chain Management', 'Marketing Management',
            'Pharmacy', 'Construction Technology and Management', 'Management',
            'Comprehensive Nursing', 'Mathematics Education', 'Educational Planning and Management',
            'Natural Science Freshman Program', 'Information Systems',
            'Business Administration and Information Systems', 'Social Science Freshman Program',
            'Law', 'Chemistry Education', 'Amharic Language, Literature and Folklore',
            'Medical Radiologic Technology', 'Broadcast and Multimedia Journalism',
            'Ethiopian Sign Language and Interpretation', 'Biomedical Engineering',
            'Geography Education', 'Sociology and Social Anthropology', 'Civics and Ethical Education',
            'Arabic Language and Communication', 'English Education', 'Chemical Engineering',
            'Geography and Environmental Studies', 'Medical Laboratory Sciences',
            'History and Heritage Studies', 'Computer Science', 'Chemistry', 'Physical Education',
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
        ]);

        $collegeByProgram = [
            'Law' => 'School of Law',
            'Civics and Ethical Education' => 'College of Education and Language Studies',
            'Doctor of Medicine' => 'College of Health Sciences',
            'Doctor of Dental Medicine (DMD)' => 'College of Health Sciences',
            'Pharmacy' => 'College of Health Sciences',
            'Comprehensive Nursing' => 'College of Health Sciences',
            'Medical Radiologic Technology' => 'College of Health Sciences',
            'Medical Laboratory Sciences' => 'College of Health Sciences',
            'Midwifery' => 'College of Health Sciences',
            'Anesthesia' => 'College of Health Sciences',
            'Doctor of Veterinary Medicine (DVM)' => 'College of Veterinary Medicine and Agriculture',
            'Veterinary Science' => 'College of Veterinary Medicine and Agriculture',
            'Public Administration and Development Management' => 'College of Business and Economics',
            'Logistics and Supply Chain Management' => 'College of Business and Economics',
            'Marketing Management' => 'College of Business and Economics',
            'Management' => 'College of Business and Economics',
            'Business Administration and Information Systems' => 'College of Business and Economics',
            'Economics' => 'College of Business and Economics',
            'Accounting and Finance' => 'College of Business and Economics',
            'Mathematics' => 'College of Natural and Computational Sciences',
            'Information Systems' => 'College of Natural and Computational Sciences',
            'Computer Science' => 'College of Natural and Computational Sciences',
            'Chemistry' => 'College of Natural and Computational Sciences',
            'Physics' => 'College of Natural and Computational Sciences',
            'Statistics' => 'College of Natural and Computational Sciences',
            'Geology' => 'College of Natural and Computational Sciences',
            'Biology' => 'College of Natural and Computational Sciences',
            'Construction Technology and Management' => 'College of Technology and Built Environment',
            'Biomedical Engineering' => 'College of Technology and Built Environment',
            'Chemical Engineering' => 'College of Technology and Built Environment',
            'Software Engineering and Computing Technology' => 'College of Technology and Built Environment',
            'Architecture' => 'College of Technology and Built Environment',
            'Urban Planning and Design' => 'College of Technology and Built Environment',
            'Electrical and Computer Engineering' => 'College of Technology and Built Environment',
            'Mechanical Engineering' => 'College of Technology and Built Environment',
            'Civil Engineering' => 'College of Technology and Built Environment',
            'Mathematics Education' => 'College of Education and Language Studies',
            'Educational Planning and Management' => 'College of Education and Language Studies',
            'Chemistry Education' => 'College of Education and Language Studies',
            'Geography Education' => 'College of Education and Language Studies',
            'English Education' => 'College of Education and Language Studies',
            'Psychology' => 'College of Education and Language Studies',
            'Physical Education' => 'College of Education and Language Studies',
            'Physics Education' => 'College of Education and Language Studies',
            'Amharic Language and Literature Education' => 'College of Education and Language Studies',
            'Special Needs and Inclusive Education' => 'College of Education and Language Studies',
            'Afaan Oromoo and Literature Education' => 'College of Education and Language Studies',
            'History Education' => 'College of Education and Language Studies',
            'Exercise and Sport Science' => 'College of Education and Language Studies',
            'Biology Education' => 'College of Education and Language Studies',
            'Amharic Language, Literature and Folklore' => 'College of Humanities, Language Studies, Journalism and Communication',
            'Broadcast and Multimedia Journalism' => 'College of Humanities, Language Studies, Journalism and Communication',
            'Ethiopian Sign Language and Interpretation' => 'College of Humanities, Language Studies, Journalism and Communication',
            'Arabic Language and Communication' => 'College of Humanities, Language Studies, Journalism and Communication',
            'English Language and Literature' => 'College of Humanities, Language Studies, Journalism and Communication',
            'Chinese Language' => 'College of Humanities, Language Studies, Journalism and Communication',
            'Afan Oromo, Literature and Communication' => 'College of Humanities, Language Studies, Journalism and Communication',
            'Sociology and Social Anthropology' => 'College of Social Sciences, Arts and Humanities',
            'Geography and Environmental Studies' => 'College of Social Sciences, Arts and Humanities',
            'History and Heritage Studies' => 'College of Social Sciences, Arts and Humanities',
            'Social Work' => 'College of Social Sciences, Arts and Humanities',
            'Fine Arts' => 'College of Social Sciences, Arts and Humanities',
            'Public Relations and Strategic Communication' => 'College of Social Sciences, Arts and Humanities',
            'Theatre and Film Arts' => 'College of Social Sciences, Arts and Humanities',
            'Music' => 'College of Social Sciences, Arts and Humanities',
            'Political Science and International Relations' => 'College of Social Sciences, Arts and Humanities',
        ];

        // Only populate modes where the Registrar portal has an unambiguous
        // undergraduate entry for this exact current program. Historical/2024
        // variants with different admission types are deliberately excluded.
        $studyModesByProgram = [
            'Doctor of Medicine' => ['Regular'],
            'Doctor of Dental Medicine (DMD)' => ['Regular'],
            'Doctor of Veterinary Medicine (DVM)' => ['Regular'],
            'Pharmacy' => ['Regular'],
            'Anesthesia' => ['Regular'],
            'Medical Radiologic Technology' => ['Regular'],
            'Medical Laboratory Sciences' => ['Regular'],
            'Mathematics Education' => ['Regular'],
            'Chemistry Education' => ['Regular'],
            'Geography Education' => ['Regular'],
            'Physics Education' => ['Regular'],
            'Biology Education' => ['Regular'],
            'Amharic Language and Literature Education' => ['Regular'],
            'English Education' => ['Regular'],
            'Afaan Oromoo and Literature Education' => ['Regular'],
            'Civics and Ethical Education' => ['Regular'],
            'History Education' => ['Regular'],
            'Physical Education' => ['Regular'],
            'Chinese Language' => ['Regular'],
            'Amharic Language, Literature and Folklore' => ['Regular'],
            'Broadcast and Multimedia Journalism' => ['Regular'],
            'Ethiopian Sign Language and Interpretation' => ['Regular'],
            'History and Heritage Studies' => ['Regular'],
            'Sociology and Social Anthropology' => ['Regular'],
            'Geology' => ['Regular'],
            'Exercise and Sport Science' => ['Regular'],
            'Music' => ['Regular'],
            'Fine Arts' => ['Regular'],
            'Theatre and Film Arts' => ['Regular'],
            'Computer Science' => ['Regular', 'Extension'],
            'Law' => ['Regular', 'Extension'],
            'Political Science and International Relations' => ['Regular', 'Extension'],
            'Public Relations and Strategic Communication' => ['Regular', 'Extension'],
            'Social Work' => ['Regular', 'Extension'],
            'Civil Engineering' => ['Regular', 'Extension'],
            'Chemical Engineering' => ['Regular', 'Extension'],
            'Biomedical Engineering' => ['Regular', 'Extension'],
            'Electrical and Computer Engineering' => ['Regular', 'Extension'],
            'Mechanical Engineering' => ['Regular', 'Extension'],
            'Software Engineering and Computing Technology' => ['Regular', 'Extension'],
        ];

        foreach ($programs as &$program) {
            $program['college'] = $collegeByProgram[$program['name']] ?? null;
            if (isset($studyModesByProgram[$program['name']])) {
                $program['study_modes'] = $studyModesByProgram[$program['name']];
            }
        }
        unset($program);

        return $programs;
    }

    private function aastuPrograms(): array
    {
        // College assignments follow the Registrar's explicit program groups.
        $programs = [];
        $groups = [
            'College of Engineering' => [
                'Architecture', 'Chemical Engineering', 'Civil Engineering',
                'Electrical and Computer Engineering', 'Electromechanical Engineering',
                'Environmental Engineering', 'Mechanical Engineering', 'Mining Engineering',
                'Software Engineering',
            ],
            'College of Natural and Applied Sciences' => [
                'Biotechnology', 'Food Science and Applied Nutrition', 'Geology', 'Industrial Chemistry',
            ],
        ];

        foreach ($groups as $college => $names) {
            foreach ($names as $name) {
                $programs[] = [
                    'name' => $name,
                    'college' => $college,
                    'degree_level' => 'Bachelor',
                    'duration_years' => $college === 'College of Engineering' ? 5 : null,
                ];
            }
        }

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

        // The current freshman directory explicitly groups these undergraduate
        // programs by college/institute. Keep the source's institutional names.
        $undergraduateColleges = [
            'Agribusiness and Value Chain Management' => 'College of Agriculture and Environmental Sciences',
            'Agricultural Economics' => 'College of Agriculture and Environmental Sciences',
            'Animal Sciences' => 'College of Agriculture and Environmental Sciences',
            'Environmental Sciences' => 'College of Agriculture and Environmental Sciences',
            'Natural Resources Management' => 'College of Agriculture and Environmental Sciences',
            'Plant Sciences' => 'College of Agriculture and Environmental Sciences',
            'Range Ecology and Biodiversity' => 'College of Agriculture and Environmental Sciences',
            'Rural Development and Agricultural Extension' => 'College of Agriculture and Environmental Sciences',
            'Biology' => 'College of Natural and Computational Sciences',
            'Chemistry' => 'College of Natural and Computational Sciences',
            'Mathematics' => 'College of Natural and Computational Sciences',
            'Molecular Biology and Biotechnology' => 'College of Natural and Computational Sciences',
            'Physics' => 'College of Natural and Computational Sciences',
            'Medicine' => 'College of Health and Medical Sciences',
            'Clinical Pharmacy' => 'College of Health and Medical Sciences',
            'Environmental Health' => 'College of Health and Medical Sciences',
            'Medical Laboratory Science' => 'College of Health and Medical Sciences',
            'Midwifery' => 'College of Health and Medical Sciences',
            'Nursing' => 'College of Health and Medical Sciences',
            'Pediatrics and Child Health Nursing' => 'College of Health and Medical Sciences',
            'Psychiatry' => 'College of Health and Medical Sciences',
            'Public Health' => 'College of Health and Medical Sciences',
            'Computer Science' => 'College of Computing and Informatics',
            'Information Science' => 'College of Computing and Informatics',
            'Information Systems' => 'College of Computing and Informatics',
            'Information Technology' => 'College of Computing and Informatics',
            'Software Engineering' => 'College of Computing and Informatics',
            'Statistics' => 'College of Computing and Informatics',
            'Veterinary Medicine' => 'College of Veterinary Medicine',
            'Veterinary Laboratory Technology' => 'College of Veterinary Medicine',
            'Agricultural Engineering' => 'Haramaya Institute of Technology',
            'Civil Engineering' => 'Haramaya Institute of Technology',
            'Chemical Engineering' => 'Haramaya Institute of Technology',
            'Electrical and Computer Engineering' => 'Haramaya Institute of Technology',
            'Food Science and Postharvest Technology' => 'Haramaya Institute of Technology',
            'Food Technology and Process Engineering' => 'Haramaya Institute of Technology',
            'Mechanical Engineering' => 'Haramaya Institute of Technology',
            'Hydraulic and Water Resources Engineering' => 'Haramaya Institute of Technology',
            'Water Resource and Irrigation Engineering' => 'Haramaya Institute of Technology',
            'Water Supply and Environmental Engineering' => 'Haramaya Institute of Technology',
            'Sport Science' => 'Sport Science Academy',
            'Gender and Development Studies' => 'College of Social Sciences and Humanities',
            'Geography and Environmental Studies' => 'College of Social Sciences and Humanities',
            'GIS' => 'College of Social Sciences and Humanities',
            'History and Heritage Management' => 'College of Social Sciences and Humanities',
            'Afan Oromo, Literature and Communication' => 'College of Social Sciences and Humanities',
            'Sociology' => 'College of Social Sciences and Humanities',
            'Tourism and Hotel Management' => 'College of Social Sciences and Humanities',
            'English Language and Literature' => 'College of Social Sciences and Humanities',
            'Journalism and Mass Communication' => 'College of Social Sciences and Humanities',
            'Accounting and Finance' => 'College of Business and Economics',
            'Economics' => 'College of Business and Economics',
            'Cooperatives' => 'College of Business and Economics',
            'Management' => 'College of Business and Economics',
            'Public Administration and Development Management' => 'College of Business and Economics',
            'Adult Education and Community Development' => 'College of Education and Behavioral Sciences',
            'Educational Planning and Management' => 'College of Education and Behavioral Sciences',
            'Special Needs and Inclusive Education' => 'College of Education and Behavioral Sciences',
            'Law' => 'College of Law',
        ];

        foreach ($programs as &$program) {
            if (isset($undergraduateColleges[$program['name']])) {
                $program['college'] = $undergraduateColleges[$program['name']];
            }
        }
        unset($program);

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
            ['name' => 'Ethiopian Languages and Literature - Amharic', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Ethiopian Languages and Literature - Gammotho', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Social Anthropology', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Sociology', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Applied Linguistics in Teaching Amharic', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'English Linguistics', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'English Literature', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Environmental Change Management', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Geoinformatics', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Governance and Development Studies', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'History and Heritage Management', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Social Anthropology', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Teaching English as a Foreign Language', 'degree_level' => 'Master', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Water Supply and Sanitary Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Water Supply and Environmental Engineering'],
            ['name' => 'Disaster Risk Management', 'degree_level' => 'PhD', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Environment and Natural Resources Management', 'degree_level' => 'PhD', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Social Anthropology', 'degree_level' => 'PhD', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Teaching English Language', 'degree_level' => 'PhD', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Civil Engineering', 'degree_level' => 'Bachelor', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Surveying', 'degree_level' => 'Bachelor', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Geotechnical Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Structural Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Construction Technology and Management', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Road and Transport Engineering', 'degree_level' => 'Master', 'college' => 'Faculty of Civil Engineering'],
            ['name' => 'Geography and Environmental Studies', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'History and Heritage Management', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Amharic Language and Literature', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Civic and Ethical Studies', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Sociology and Anthropology', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'English Language and Literature', 'degree_level' => 'Bachelor', 'college' => 'College of Social Sciences and Humanities'],
            ['name' => 'Special Needs and Inclusive Education', 'degree_level' => 'Bachelor', 'college' => 'School of Pedagogical and Behavioral Sciences'],
            ['name' => 'Educational Planning and Management', 'degree_level' => 'Bachelor', 'college' => 'School of Pedagogical and Behavioral Sciences'],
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

        $programs = array_merge($programs, $this->bahirDarUndergraduatePrograms());

        return $programs;
    }

    /**
     * Undergraduate first-degree programs and delivery modes transcribed from
     * BDU Registrar's 2025 catalogue and current Continuing and Distance
     * Education pages. Duplicate names across delivery modes are consolidated.
     */
    private function bahirDarUndergraduatePrograms(): array
    {
        $records = [
            // Business and Economics: Registrar lists these under Extension
            // and Distance; the college page confirms these are first degrees.
            ['Accounting and Finance', 'College of Business and Economics', ['Regular', 'Extension', 'Summer', 'Distance']],
            ['Economics', 'College of Business and Economics', ['Regular', 'Extension', 'Summer', 'Distance']],
            ['Management', 'College of Business and Economics', ['Regular', 'Extension', 'Summer', 'Distance']],
            ['Marketing Management', 'College of Business and Economics', ['Regular', 'Extension', 'Summer', 'Distance']],
            ['Logistics and Supply Chain Management', 'College of Business and Economics', ['Regular', 'Extension', 'Summer', 'Distance']],
            ['Tourism Management', 'College of Business and Economics', ['Regular', 'Extension', 'Summer', 'Distance']],
            ['Hotel Management', 'College of Business and Economics', ['Regular', 'Extension', 'Summer', 'Distance']],

            // Law and humanities.
            ['Law', 'Law', ['Extension', 'Summer']],
            ['Governance and Developmental Studies', 'Law', ['Extension']],
            ['English Language and Literature', 'Faculty of Humanities', ['Extension', 'Distance', 'Summer']],
            ['Ethiopian Language and Literature- Amharic', 'Faculty of Humanities', ['Extension', 'Distance', 'Summer']],
            ['Folklore / Culture Studies', 'Faculty of Humanities', ['Extension', 'Distance']],
            ['Ge’ez Language and Literature', 'Faculty of Humanities', ['Extension', 'Distance']],
            ['Journalism and Communications', 'Faculty of Humanities', ['Extension', 'Distance']],
            ['Cinema and Theatre Arts', 'Faculty of Humanities', ['Extension']],

            // Social sciences.
            ['Civics and Ethical Studies', 'Faculty of Social Science', ['Extension', 'Distance', 'Summer']],
            ['Geography', 'Faculty of Social Science', ['Extension', 'Distance', 'Summer']],
            ['Sociology', 'Faculty of Social Science', ['Extension', 'Distance']],
            ['Political Science', 'Faculty of Social Science', ['Extension', 'Distance']],
            ['Philosophy', 'Faculty of Social Science', ['Extension', 'Distance']],
            ['Gender and Developmental Studies', 'Faculty of Social Science', ['Extension', 'Distance']],
            ['Social Work', 'Faculty of Social Science', ['Extension', 'Distance']],
            ['History', 'Faculty of Humanities', ['Summer']],
            ['Special Needs and Inclusive Education', 'College of Education', ['Summer']],
            ['Adult Education and Community Development', 'College of Education', ['Summer']],

            // Sport Academy.
            ['Physical Education', 'Sport Academy', ['Extension']],
            ['Sport Science', 'Sport Academy', ['Extension', 'Distance', 'Summer']],

            // Engineering, computing and textile offerings explicitly marked
            // First Degree + Extension in the Registrar's 2025 catalogue (page 4).
            // Agriculture rows with blank degree/mode cells are intentionally omitted.
            ['Fashion Design', 'Ethiopian Institute of Textile and Fashion Technology (EiTEX)', ['Extension']],
            ['Garment Engineering', 'Ethiopian Institute of Textile and Fashion Technology (EiTEX)', ['Extension']],
            ['Leather Product Engineering', 'Ethiopian Institute of Textile and Fashion Technology (EiTEX)', ['Extension']],
            ['Textile and Apparel Merchandising', 'Ethiopian Institute of Textile and Fashion Technology (EiTEX)', ['Extension']],
            ['Textile Technology', 'Ethiopian Institute of Textile and Fashion Technology (EiTEX)', ['Summer']],
            ['Computer Science', 'Faculty of Computing', ['Extension', 'Summer']],
            ['Software Engineering', 'Faculty of Computing', ['Extension']],
            ['Information Technology', 'Faculty of Computing', ['Summer']],
            ['Material Science and Engineering', 'School of Material Science and Engineering', ['Extension']],
            ['Civil Engineering', 'Faculty of Civil & Water Resource Engineering', ['Extension', 'Summer']],
            ['Hydraulic and Water Resource Engineering', 'Faculty of Civil & Water Resource Engineering', ['Extension', 'Summer']],
            ['Water Resources and Irrigation Engineering', 'Faculty of Civil & Water Resource Engineering', ['Extension']],
            ['Electrical Engineering', 'Faculty of Electrical and Computer Engineering', ['Extension']],
            ['Computer Engineering', 'Faculty of Electrical and Computer Engineering', ['Extension']],
            ['Human Nutrition', 'Faculty of Chemical & Food Engineering', ['Extension']],
            ['Mechanical Engineering', 'Faculty of Mechanical & Industrial Engineering', ['Extension', 'Summer']],
            ['Automotive Engineering', 'Faculty of Mechanical & Industrial Engineering', ['Extension']],
            ['Electromechanical Engineering', 'Faculty of Mechanical & Industrial Engineering', ['Extension']],
            ['Industrial Engineering', 'Faculty of Mechanical & Industrial Engineering', ['Extension']],
        ];

        $programs = [];

        foreach ($records as [$name, $college, $modes]) {
            $key = mb_strtolower($name);

            if (! isset($programs[$key])) {
                $programs[$key] = [
                    'name' => $name,
                    'college' => $college,
                    'degree_level' => 'Bachelor',
                    'study_modes' => [],
                ];
            }

            $programs[$key]['study_modes'] = array_values(array_unique(array_merge(
                $programs[$key]['study_modes'],
                $modes
            )));
        }

        return array_values($programs);
    }

    /**
     * Jimma University programs transcribed from its consolidated official
     * programme list and Registrar postgraduate publication. This is a
     * source-backed selection, not a claim that every campus intake is listed.
     */
    private function jimmaPrograms(): array
    {
        $programs = [];
        $groups = [
            'Jimma Institute of Technology' => [
                'Bachelor' => [
                    'Architecture and Urban Planning', 'Biomedical Engineering', 'Chemical Engineering',
                    'Civil Engineering', 'Computer Science', 'Electrical and Computer Engineering',
                    'Hydraulics and Water Resources Engineering', 'Information Science',
                    'Information Technology', 'Material Engineering', 'Mechanical Engineering',
                    'Software Engineering',
                ],
            ],
            'College of Natural Sciences' => [
                'Bachelor' => [
                    'Biology', 'Chemistry', 'Mathematics', 'Physics', 'Sport Science', 'Statistics',
                    'Biology Education', 'Chemistry Education', 'Mathematics Education',
                    'Physics Education', 'Sport Science Education',
                ],
                'Master' => [
                    'Applied Mathematics', 'Botanical Science', 'Chemistry', 'Ecology',
                    'Mathematics', 'Physics', 'Zoological Science',
                ],
            ],
            'College of Social Sciences and Humanities' => [
                'Bachelor' => [
                    'Afan Oromo and Literature', 'Amharic Language and Literature',
                    'English Language and Literature', 'Geography and Environmental Studies',
                    'History and Heritage Management', 'Media and Communication Studies',
                    'Music', 'Oromo Folklore and Literature', 'Psychology', 'Sociology',
                ],
                'Master' => [
                    'Developmental Psychology', 'Social Psychology', 'Teaching English as a Foreign Language',
                    'Geography and Environmental Studies', 'History and Heritage Management',
                ],
            ],
            'College of Business and Economics' => [
                'Bachelor' => [
                    'Accounting and Finance', 'Banking and Finance', 'Economics', 'Management',
                    'Hospitality and Tourism Management',
                ],
                'Master' => [
                    'Logistics and Supply Chain Management', 'Project Management and Finance',
                    'Public Management', 'Development Economics',
                ],
            ],
            'College of Law and Governance' => [
                'Bachelor' => ['Law', 'Governance and Development Studies', 'Civics'],
                'Master' => ['Governance and Development Studies', 'Commercial and Investment Law'],
            ],
            'College of Education and Behavioral Sciences' => [
                'Bachelor' => [
                    'Psychology', 'Special Needs and Inclusive Education',
                    'Educational Planning and Management',
                ],
                'Master' => [
                    'Counseling Psychology', 'Developmental Psychology', 'Curriculum and Instruction',
                    'Educational Leadership', 'Educational Psychology',
                    'Early Childhood Care and Education', 'Social Psychology', 'School Leadership',
                ],
            ],
            'College of Agriculture and Veterinary Medicine' => [
                'Bachelor' => [
                    'Animal Health', 'Animal Science', 'Plant Science', 'Agricultural Economics',
                    'Agribusiness and Value Chain Management', 'Natural Resources Management',
                ],
                'Master' => [
                    'Agricultural Economics', 'Agribusiness and Value Chain Management',
                    'Animal Production', 'Animal Nutrition', 'Plant Science',
                ],
            ],
        ];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = ['name' => $name, 'college' => $college, 'degree_level' => $level];
                }
            }
        }

        return $programs;
    }

    /**
     * Dire Dawa University Registrar Student Handbook 2025/2026.
     * Only named degrees are included; graduate specialties remain separate
     * only where the handbook explicitly identifies them as such.
     */
    private function direDawaPrograms(): array
    {
        $programs = [];
        $groups = [
            'College of Medicine and Health Sciences' => [
                'Bachelor' => [
                    'Psychiatry Nursing', 'Medical Laboratory', 'Medicine', 'Midwifery',
                    'Nursing', 'Anesthesia',
                ],
                'Master' => ['Public Health Nutrition', 'General Public Health'],
            ],
            'College of Natural and Computational Sciences' => [
                'Bachelor' => [
                    'Sport Science', 'Statistics', 'Physics', 'Mathematics', 'Geology',
                    'Biology', 'Chemistry',
                ],
                'Master' => [
                    'Applied Mathematics', 'Medical Physics', 'Solid State Physics',
                    'Mathematical Education', 'Differential Equations', 'Applied Physics',
                    'Soil Science',
                ],
            ],
            'College of Business and Economics' => [
                'Bachelor' => [
                    'Accounting and Finance', 'Banking and Finance', 'Economics',
                    'Land and Real Property Valuation', 'Logistics and Supply Chain Management',
                    'Management', 'Marketing Management',
                    'Public Administration and Development Management',
                ],
                'Master' => [
                    'Business Administration', 'Development Economics',
                    'Environmental and Natural Resource Economics', 'Development Management',
                    'Logistics and Supply Chain Management', 'Project Planning and Management',
                    'Marketing Management', 'Accounting and Finance',
                    'Finance and Investment Analysis', 'Governance',
                ],
            ],
            'College of Social Sciences and Humanities' => [
                'Bachelor' => [
                    'Amharic Language and Literature', 'Civics and Ethical Studies',
                    'English Language and Literature', 'Geography and Environmental Studies',
                    'History and Heritage Management', 'Oromo Language and Literature',
                    'Political Science and International Relations', 'Psychology',
                    'Sociology and Social Anthropology', 'Somali Language and Literature',
                    'Journalism and Communication',
                ],
                'Master' => [
                    'Teaching English as a Foreign Language', 'Teaching Amharic Language',
                    'GIS and Remote Sensing', 'Disaster Risk Management',
                    'Urban and Regional Development Planning',
                ],
            ],
            'Institute of Technology' => [
                'Bachelor' => [
                    'Software Engineering', 'Computer Science', 'Information Technology',
                    'Electrical and Computer Engineering', 'Mechanical Engineering',
                    'Industrial Engineering', 'Civil Engineering', 'Survey Engineering',
                    'Architecture', 'Construction Technology Management', 'Chemical Engineering',
                    'Food Process Engineering', 'Textile Engineering', 'Apparel and Fashion Design',
                ],
                'Master' => [
                    'Structural Engineering', 'Geotechnical Engineering',
                    'Transportation Engineering', 'Construction Technology',
                    'Manufacturing Engineering', 'Production Engineering and Management',
                    'Thermal Engineering', 'Mechanical Design Engineering',
                    'Communication Engineering', 'Power Electronics and Electrical Drives',
                    'Computer Science', 'Information Technology', 'Process Engineering',
                    'Geodesy and Geomatics Engineering',
                ],
            ],
            'School of Law' => ['Bachelor' => ['Law']],
        ];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = ['name' => $name, 'college' => $college, 'degree_level' => $level];
                }
            }
        }

        return $programs;
    }

    /**
     * Dilla University's live Registrar program portal. The portal contains
     * duplicate delivery variants, historical labels and malformed unit rows;
     * this method normalizes clear degree names and excludes pseudo-programs.
     */
    private function dillaPrograms(): array
    {
        $programs = [];
        $groups = [
            'College of Agriculture and Natural Resources' => [
                'Bachelor' => [
                    'Natural Resource Management', 'Animal Science', 'Horticulture',
                    'Plant Science', 'Veterinary Science', 'Land Administration and Surveying',
                    'Water Resource and Irrigation Management', 'Agricultural Economics',
                ],
                'Master' => [
                    'Animal Production', 'Agroforestry', 'Horticulture', 'Agricultural Economics',
                    'Agronomy', 'Coffee Science', 'Natural Resources Management',
                ],
                'PhD' => ['Natural Resources Management for Sustainable Agriculture'],
            ],
            'College of Business and Economics' => [
                'Bachelor' => [
                    'Logistics and Transport Management', 'Management', 'Accounting and Finance',
                    'Economics', 'Logistics and Supply Chain Management', 'Public Administration',
                ],
                'Master' => ['Business Administration', 'Business Administration in Finance', 'Development Economics'],
            ],
            'Department of Computer Science' => [
                'Bachelor' => ['Computer Science'],
                'Master' => ['Computer Science and Networking'],
            ],
            'College of Health and Medical Sciences' => [
                'Bachelor' => [
                    'Environmental Health', 'Medical Laboratory Science', 'Psychiatry',
                    'Public Health', 'Midwifery', 'Anesthesia', 'Comprehensive Nursing',
                    'Neonatal Nursing', 'Emergency and Critical Care Nursing', 'Nursing', 'Pharmacy',
                ],
                'Master' => [
                    'Public Health in Environmental Health', 'Reproductive Health',
                    'Advanced Clinical Anesthesia', 'Human Nutrition',
                ],
                'PhD' => ['Public Health'],
            ],
            'Institute of Education and Behavioral Science' => [
                'Bachelor' => [
                    'Community Based Inclusive Development', 'Inclusive Education and Rehabilitation',
                ],
                'Master' => [
                    'Curriculum and Quality Assurance in Education', 'Early Childhood Education',
                    'Education Management Information System',
                ],
            ],
            'College of Natural and Computational Sciences' => [
                'Bachelor' => [
                    'Geology', 'Biology', 'Chemistry', 'Mathematics', 'Physics',
                    'Sport Science', 'Statistics',
                ],
                'Master' => [
                    'Analytical Chemistry', 'Biomedical Science', 'Biotechnology',
                    'Botanical Science', 'Health and Fitness', 'Physics',
                    'Mathematics', 'Sport and Exercise Psychology',
                ],
            ],
            'College of Social Sciences and Humanities' => [
                'Bachelor' => [
                    'Amharic Language and Literature', 'English Language and Literature',
                    'Geography and Environmental Studies', 'History and Heritage Management',
                    'Peace and Conflict Studies', 'Teaching Oromo Language',
                ],
                'Master' => [
                    'Geography and Environmental Studies', 'History and Heritage Management',
                    'Peace and Conflict Studies', 'Teaching English as a Foreign Language',
                    'GIS and Remote Sensing', 'Teaching Amharic',
                ],
                'PhD' => ['Multiculturalism and Governance'],
            ],
            'College of Engineering and Technology' => [
                'Bachelor' => [
                    'Architecture', 'Automotive Engineering', 'Food Engineering',
                    'Water Resources Engineering', 'Civil Engineering', 'Computer Engineering',
                    'Construction Technology and Management', 'Electrical and Computer Engineering',
                    'Electrical Engineering', 'Hydraulics and Water Resource Engineering',
                    'Manufacturing', 'Mechanical Engineering',
                ],
            ],
            'School of Law' => ['Bachelor' => ['Law']],
        ];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = ['name' => $name, 'college' => $college, 'degree_level' => $level];
                }
            }
        }

        return $programs;
    }

    /**
     * Debre Berhan University programs from current college pages and its
     * published postgraduate catalogue. Degree levels are assigned only where
     * the source identifies the qualification.
     */
    private function debreBerhanPrograms(): array
    {
        $programs = [];
        $groups = [
            'College of Agriculture and Natural Resource Sciences' => [
                'Bachelor' => [
                    'Animal Science', 'Plant Science', 'Agricultural Economics',
                    'Biotechnology', 'Horticulture', 'Natural Resource Management',
                ],
                'Master' => [
                    'Soil Science', 'Crop Protection', 'Agronomy', 'Animal Production',
                    'Animal Nutrition', 'Dairy Science and Technology', 'Veterinary Public Health',
                    'Soil and Water Conservation', 'GIS and Remote Sensing', 'Climate Change',
                    'Hydrology', 'Environmental Science', 'Rural Transformation Management',
                ],
                'PhD' => ['Animal Production', 'Soil Science', 'GIS and Remote Sensing'],
            ],
            'College of Natural and Computational Sciences' => [
                'Bachelor' => ['Chemistry', 'Biology', 'Physics', 'Mathematics', 'Sport Science'],
                'Master' => [
                    'Botanical Sciences', 'Zoological Sciences', 'Applied Microbiology',
                    'Aquaculture and Fisheries Science', 'Organic Chemistry', 'Analytical Chemistry',
                    'Inorganic Chemistry', 'Nuclear Physics', 'Solid State Physics',
                    'Material Science and Engineering', 'Astronomy and Astrophysics',
                    'Differential Equations', 'Mathematical Modeling', 'Sport Management',
                ],
                'PhD' => [
                    'Mathematical Modeling', 'Mathematics', 'Biology',
                    'Applied Chemistry', 'Nuclear Science and Engineering',
                ],
            ],
            'College of Social Sciences and Humanities' => [
                'Bachelor' => [
                    'Amharic Language and Literature', 'English Language and Literature',
                    'Geography and Environmental Studies', 'History and Heritage Management',
                    'Psychology', 'Sociology', 'Civics and Ethical Studies',
                    'Journalism and Communications',
                ],
                'Master' => [
                    'Applied Linguistics in Teaching Amharic',
                    'Teaching English as a Foreign Language',
                    'Environment and Sustainable Development', 'Urban Management and Development',
                    'Developmental Psychology', 'Special Needs and Inclusive Education',
                    'Early Child Care and Education',
                ],
                'PhD' => ['History and Heritage Management'],
            ],
            'College of Business and Economics' => [
                'Bachelor' => ['Management'],
                'Master' => [
                    'Business Administration', 'Project Management', 'Accounting and Finance',
                    'Development Economics', 'Marketing Management',
                    'Logistics and Supply Chain Management', 'Tourism and Hospitality Management',
                    'Financial Economics', 'Corporate Finance and Financial Markets',
                ],
                'Doctoral Professional' => ['Doctor of Business Administration'],
            ],
            'College of Computing' => [
                'Bachelor' => ['Software Engineering', 'Computer Science', 'Information Technology'],
                'Master' => ['Information Systems', 'Computer Networking and Security'],
            ],
            'College of Health Sciences' => [
                'Master' => [
                    'Epidemiology', 'Reproductive and Family Health', 'General Public Health',
                    'Health Service Management', 'Public Health Nutrition', 'Pediatrics and Child Health Nursing',
                    'Maternity and Reproductive Health Nursing', 'Adult Health Nursing',
                    'Pharmacology', 'Medical Physiology', 'Medical Parasitology and Vector Control',
                    'Clinical Pharmacy', 'Social and Administrative Pharmacy',
                ],
                'PhD' => ['Public Health and Epidemiology'],
            ],
            'College of Engineering' => [
                'Master' => [
                    'Motor Vehicle Engineering', 'Process Engineering', 'Mechanical Design Engineering',
                    'Manufacturing and Production System Engineering', 'Electrical Power Engineering',
                    'Food Engineering',
                ],
            ],
            'School of Law' => ['Master' => ['Business and Investment Law']],
        ];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = ['name' => $name, 'college' => $college, 'degree_level' => $level];
                }
            }
        }

        return $programs;
    }

    /**
     * Oda Bultum University's published college-level catalogues. This is
     * intentionally limited to colleges with explicit program lists on their
     * official pages; no missing college is inferred from the university-wide
     * headline total.
     */
    private function odaBultumPrograms(): array
    {
        $programs = [];
        $groups = [
            'Institute of Technology' => [
                'Bachelor' => [
                    'Civil Engineering', 'Electrical and Computer Engineering',
                    'Food Engineering', 'Hydraulics and Water Resource Engineering',
                    'Mechanical Engineering', 'Surveying Engineering',
                    'Water Resource and Irrigation Engineering',
                    'Water Supply and Environmental Engineering',
                ],
            ],
            'College of Health Science' => [
                'Bachelor' => ['Medical Laboratory Sciences', 'Midwifery', 'Nursing'],
            ],
            'College of Business and Economics' => [
                'Bachelor' => ['Economics', 'Accounting and Finance', 'Management', 'Marketing Management'],
                'Master' => ['Economics', 'Accounting and Finance', 'Management', 'Marketing Management'],
            ],
            'College of Agriculture' => [
                'Bachelor' => [
                    'Agribusiness and Value Chain Management', 'Agricultural Economics',
                    'Animal Science', 'Food Science and Postharvest Technology',
                    'Horticulture', 'Plant Science', 'Rural Development and Agricultural Extension',
                ],
                'Master' => ['Agricultural Economics', 'Agronomy', 'Animal Production', 'Crop Protection'],
            ],
            'College of Natural and Computational Sciences' => [
                'Bachelor' => [
                    'Biology', 'Chemistry', 'Computer Science', 'Mathematics',
                    'Physics', 'Sport Science', 'Statistics',
                ],
            ],
            'College of Natural Resource and Environmental Science' => [
                'Bachelor' => [
                    'Biodiversity and Ecotourism Management', 'Environmental Science',
                    'Forestry', 'Natural Resource Management',
                    'Soil Resource and Watershed Management',
                ],
                'Master' => [
                    'Agroforestry', 'Soil Resource Management',
                    'Integrated Watershed Management',
                ],
            ],
            'College of Social Sciences and Humanities' => [
                'Bachelor' => [
                    'Afan Oromo and Literature', 'Civics and Ethical Studies',
                    'Educational Planning and Management', 'English Language and Literature',
                    'Geography and Environmental Studies', 'History and Heritage Management',
                    'Oromo Folklore and Literature', 'Psychology', 'Sociology',
                ],
                'Master' => ['History and Culture Studies', 'Educational Psychology'],
            ],
            'Institute of Land Administration' => [
                'Bachelor' => ['Land Administration', 'Geographic Information System and Remote Sensing', 'Property Valuation'],
                'Master' => ['Geographic Information System and Remote Sensing'],
            ],
        ];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = ['name' => $name, 'college' => $college, 'degree_level' => $level];
                }
            }
        }

        return $programs;
    }

    /**
     * Salale University programs from official college/department pages.
     * The university's directorate reports 43 UG and 33 PG offerings overall,
     * but only the programs explicitly enumerated on accessible official pages
     * are included here; the seeder does not claim complete coverage.
     */
    private function salalePrograms(): array
    {
        $programs = [];
        $groups = [
            'College of Natural Sciences' => [
                'Bachelor' => [
                    'Biology', 'Chemistry', 'Computer Science', 'Geology',
                    'Mathematics', 'Physics', 'Sport Science', 'Statistics',
                ],
                'Master' => ['Analytical Chemistry', 'Organic Chemistry', 'Inorganic Chemistry', 'Physical Chemistry'],
            ],
            'School of Law' => [
                'Bachelor' => ['Law'],
                'Master' => ['Judicial Studies', 'International Trade and Investment Law'],
            ],
            'College of Agriculture and Natural Resources' => [
                'Bachelor' => [
                    'Agribusiness and Value Chain Management', 'Agricultural Economics',
                    'Animal Science', 'Forestry', 'Veterinary Science',
                    'Water Resources and Irrigation Management',
                    'Rural Development and Agricultural Extension',
                ],
                'Master' => [
                    'Agricultural Economics', 'Agronomy', 'Animal Production',
                    'Natural Resource Management', 'Soil Science',
                ],
            ],
            'College of Social Sciences and Humanities' => [
                'Bachelor' => ['History and Heritage Management', 'English Language and Literature'],
                'Master' => ['History and Heritage Management'],
            ],
        ];

        foreach ($groups as $college => $levels) {
            foreach ($levels as $level => $names) {
                foreach ($names as $name) {
                    $programs[] = ['name' => $name, 'college' => $college, 'degree_level' => $level];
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
