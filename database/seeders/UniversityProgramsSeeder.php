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
            'adama-science-and-technology-university' => [
                'source' => 'https://www.astu.edu.et/index.php/24-academics',
                'verified_at' => '2026-12-24',
                'programs' => $this->astuPrograms(),
            ],
            'haramaya-university' => [
                'source' => 'https://www.haramaya.edu.et/freshmandirectorate/academic-program/freshman-undergraduate-academic-programs/',
                'verified_at' => '2026-12-24',
                'programs' => $this->haramayaPrograms(),
            ],
            'arba-minch-university' => [
                'source' => 'https://www.amu.edu.et/en/programs',
                'verified_at' => '2026-12-24',
                'programs' => $this->amuPrograms(),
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
        return $this->rows([
            'Meteorology and Hydrology', 'Electrical Engineering',
            'Power Systems Engineering', 'Computer Engineering', 'Communication Engineering',
            'Electronics Engineering', 'Control Engineering', 'Animal Sciences', 'Animal Health',
            'Fisheries, Wetland and Wildlife Management', 'Plant Sciences',
            'Natural Resources Management', 'Agricultural Economics',
            'Agribusiness and Value Chain Management', 'Agricultural Extension',
            'Rural Development and Agricultural Extension', 'Horticulture',
            'Food Science and Technology', 'Forestry',
            'Geography and Environmental Studies', 'History', 'Amharic',
            'Civic and Ethical Education', 'Sociology and Anthropology',
            'English Language and Literature', 'Economics', 'Management',
            'Accounting and Finance', 'Tourism Management', 'Hotel Management',
            'Finance and Development Economics', 'Logistics and Supply Chain Management',
            'Business Administration and Information Systems', 'Marketing Management',
        ]);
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
